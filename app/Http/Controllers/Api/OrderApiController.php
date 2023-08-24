<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\User\OrderListResource;
use App\Models\Cart;
use App\Models\DeliveryMethod;
use App\Models\Order;
use App\Models\PaymentMethod;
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


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse|\stdClass
    {
        $query = $request->input('query', false);

        if (!$query) {
            return response()->json(false);
        } else {
            $cartId = (isset($query['cartId'])) ? $query['cartId'] : false;
            $userId = (isset($query['userId'])) ? $query['userId'] : false;
            $paymentMethodId = (isset($query['paymentMethodId'])) ? $query['paymentMethodId'] : false;
            $deliveryMethodId = (isset($query['deliveryMethodId'])) ? $query['deliveryMethodId'] : false;

            if (!$cartId or !$userId) {
                return response()->json(false);
            }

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

            if ($paymentMethodId)
                $order->payment_method_id = $paymentMethodId;

            if ($deliveryMethodId)
                $order->delivery_method_id = $deliveryMethodId;

            if (!$paymentMethodId or !$deliveryMethodId) {
                $order->status_id = 6;
            }

            $order->save();

            $return = new \stdClass();
            $return->orderId = $order->id;

            return $return;
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request): JsonResponse|\stdClass
    {
        $query = $request->input('query', false);

        if ($query) {
            $id = (isset($query['id'])) ? $query['id'] : null;

            if ($id) {
                $return = new \stdClass();

                $order = Order::where('id', $id)->with('user', 'status')->first();

                $return->user = collect($order->user);
                $return->status = $order->status->name;
                $return->payment = PaymentMethod::where('id', $order->payment_method_id)->first();

                if ($order->delivery_method_id)
                    $return->delivery = DeliveryMethod::where('id', $order->delivery_method_id)->first();

                $carts = Cart::where('cart_id', $order->cart_id)->with('product')->get();

                foreach ($carts as $id => $cart) {
                    $return->items[$id] = collect($cart->product);
                    $return->items[$id]['quantity'] = $cart->quantity;
                }

                return $return;

            } else {
                return response()->json(false);
            }

        } else {
            return response()->json(false);
        }
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request): JsonResponse|Collection
    {
        $query = $request->input('query', false);

        if (!$query) {
            return response()->json(false);
        }

        $orderId = (isset($query['orderId'])) ? $query['orderId'] : null;
        $statusId = (isset($query['statusId'])) ? $query['statusId'] : null;
        $paymentMethodId = (isset($query['paymentMethodId'])) ? $query['paymentMethodId'] : null;
        $deliveryMethodId = (isset($query['deliveryMethodId'])) ? $query['deliveryMethodId'] : null;

        if (!$orderId or !$statusId) {
            return response()->json(false);
        }

        $order = Order::where('id', $orderId)->first();
        $order->status_id = $statusId;

        if ($paymentMethodId)
            $order->payment_method_id = $paymentMethodId;

        if ($deliveryMethodId)
            $order->delivery_method_id = $deliveryMethodId;

        $order->save();

        return collect($order);
    }
}
