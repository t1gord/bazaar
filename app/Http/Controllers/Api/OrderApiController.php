<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Error;
use App\Http\Controllers\Controller;
use App\Http\Resources\Product\OrderProductResource;
use App\Http\Resources\User\OrderListResource;
use App\Http\Resources\User\OrderResource;
use App\Models\Cart;
use App\Models\DeliveryMethod;
use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class OrderApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = $request->input('query', false);
        $userId = $query['userId'] ?? false;

        if (!$query) {
            return response()->json([
                'ok' => false,
                'error' => 'query is empty'
            ]);
        }

        if ($userId) {
            $orders = Order::where('user_id', $userId)
                ->with('user', 'status')
                ->withCount('carts')
                ->get();

            return OrderListResource::collection($orders);

        }

        return response()->json([
            'ok' => false,
            'error' => 'userId is empty'
        ]);
    }


    public function store(Request $request, $newUser = false, $cartId = false, $userId = false): JsonResponse|\stdClass
    {
        $query = $request->input('query');
        if ($newUser)
            $query = $query['order'] ?? false;

        if (!$query)
            return Error::empty('query');

        if (!$cartId)
            $cartId = (isset($query['cartId'])) ? $query['cartId'] : false;

        if (!$userId)
            $userId = (isset($query['userId'])) ? $query['userId'] : false;

        $paymentId = (isset($query['paymentId'])) ? $query['paymentId'] : false;
        $deliveryId = (isset($query['deliveryId'])) ? $query['deliveryId'] : false;

        if ($newUser) {
            $deliveryId = new DeliveryMethodApiController();
            $deliveryId = $deliveryId->action($request, true, $userId);
        }


        if (!$cartId or !$userId)
            return Error::empty('query.cartId or query.userId');


        $cartItems = Cart::where('cart_id', $cartId)->where('ordered', false)->get();

        if ($cartItems->isEmpty()) {
            return response()->json('товары из этой корзины уже в заказе');
        }

        foreach ($cartItems as $item) {
            $item->ordered = true;
            $item->save();
        }

        $order = new Order;
        $order->cart_id = $cartId;
        $order->user_id = $userId;

        if ($paymentId)
            $order->payment_method_id = $paymentId;

        if ($deliveryId)
            $order->delivery_method_id = $deliveryId;

        if (!$paymentId or !$deliveryId) {
            $order->status_id = 6;
        }

        $order->save();

        $return = new \stdClass();
        $return->orderId = $order->id;

        return $return;

    }


    public function newUserStore(Request $request)
    {
        $query = $request->input('query', false);
        if (!$query)
            return Error::empty('query');


        // создаем нового пользователя
        $userData = $query['user'] ?? false;
        if (!$userData)
            return Error::empty('query.user');

        $user = new UserApiController();
        $user = $user->registration($request, true);

        if (!$user instanceof Model)
            return $user;


        // переносим корзину из cookies в БД
        $cartData = $query['cart'] ?? false;
        if (!$cartData) {
            $user->delete();
            return Error::empty('query.cart');
        }

        $cart = new CartApiController();
        $cartId = $cart->store($request, true, $user->id);

        if (!is_numeric($cartId)) {
            $user->delete();
            return $cartId;
        }


        // переносим избранное из cookies в БД
        $favoriteData = $query['favorite'] ?? false;

        if ($favoriteData) {
            $favorite = new UserApiController();
            $favorite = $favorite->importFavoriteFromCookies($request, true, $user->id);
            if (isset($favorite->getData()->data->error)) {
                $user->delete();
                return $favorite;
            }
        }


        // создаем новый заказ
        $orderData = $query['order'] ?? false;
        if (!$orderData) {
            $user->delete();
            return Error::empty('query.order');
        }

        $return = $this->store($request, true, $cartId, $user->id);
        $return->userId = $user->id;

        return $return;
    }


    public function show(Request $request, $order = null): JsonResponse|OrderResource
    {
        $query = $request->input('query', false);
        if (!$query)
            return Error::empty('query');

        if (!$order) {
            $id = $query['id'] ?? false;
            if (!$id)
                return Error::empty('query.id');

            $order = Order::where('id', $id)->with('user', 'status')->withCount('carts')->first();
            if (!$order)
                return Error::notFound($id, 'Order');
        }

//        $return = new \stdClass();
//
//        $return->status = $order->status->name;
//        $return->payment = PaymentMethod::where('id', $order->payment_method_id)->first();
//
//        if ($order->delivery_method_id)
//            $return->delivery = DeliveryMethod::where('id', $order->delivery_method_id)->first();
//
//        $carts = Cart::where('cart_id', $order->cart_id)->with('product')->get();
//
//        foreach ($carts as $id => $cart) {
//            $return->products[$id] = new OrderProductResource($cart->product);
//            $return->products[$id]['quantity'] = $cart->quantity;
//        }

        return new OrderResource($order);


    }


    public function update(Request $request): JsonResponse|\stdClass
    {
        $query = $request->input('query', false);

        if (!$query) {
            return response()->json(false);
        }

        $orderId = (isset($query['orderId'])) ? $query['orderId'] : null;
        $statusId = (isset($query['statusId'])) ? $query['statusId'] : null;
        $paymentId = (isset($query['paymentId'])) ? $query['paymentId'] : null;
        $deliveryId = (isset($query['deliveryId'])) ? $query['deliveryId'] : null;

        if (!$orderId or !$statusId) {
            return response()->json(false);
        }

        $order = Order::where('id', $orderId)->first();
        $order->status_id = $statusId;

        if ($paymentId)
            $order->payment_method_id = $paymentId;

        if ($deliveryId)
            $order->delivery_method_id = $deliveryId;

        $order->save();

        return $this->show($request, $order);
    }


    public function payments(): JsonResponse
    {
        return response()->json([
            'data' => PaymentMethod::where('active', true)->orderBy('id')->get()
        ]);
    }

    public function statuses(): JsonResponse
    {
        return response()->json([
            'data' => OrderStatus::all()
        ]);
    }
}
