<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Constants\ErrorCode;
use App\Helpers\Error;
use App\Helpers\RussianPost;
use App\Http\Requests\OrderNewUserStoreRequest;
use App\Http\Requests\OrderShowRequest;
use App\Http\Requests\UserRequest;
use App\Http\Resources\PaymentMethodResource;
use App\Http\Resources\User\OrderListResource;
use App\Http\Resources\User\OrderResource;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\PaymentMethod;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderApiController extends ApiController
{
    /**
     * Получить список заказов пользователя
     *
     * @param UserRequest $request
     * @return JsonResponse
     */
    public function list(UserRequest $request): JsonResponse
    {
        $userId = $request->input('query.userId', false);

        $additional = $request->input('additional');

        $orders = Order::where('user_id', $userId)
            ->with('status', 'carts')
            ->withCount('carts');

        // фильтрация по году создания
        if (isset($additional['filters']['year'])) {
            $orders = $orders->whereYear('created_at', '=', $additional['filters']['year']);
        }

        // фильтрация по статусу заказа
        if (isset($additional['filters']['status'])) {
            $orders = $orders->where('status_id', '=', $additional['filters']['status']);
        }

        return $this->sendResponse(OrderListResource::collection($orders->get()));
    }


    /**
     * Получить заказ пользователя
     *
     * @param OrderShowRequest $request
     * @param $order
     * @return JsonResponse
     */
    public function show(OrderShowRequest $request, $order = null): JsonResponse
    {
        if (!$order) {
            $order = Order::where('id', $request->input('query.id'))
                ->with('user', 'status')
                ->withCount('carts')
                ->first();
        }

        return $this->sendResponse(new OrderResource($order));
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

        $paymentId = $query['paymentId'] ?? false;
        $deliveryId = $query['deliveryId'] ?? false;
        $deliveryFrom = 101000; //TODO убрать в хуки, добавлять дату доставки на этом этапе и получать из Мой Склад, после отправки заказа
        $deliveryTo = $query['deliveryToIndex'] ?? false;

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

        if ($deliveryFrom and $deliveryTo) {
            $order->delivery_date = RussianPost::period($deliveryFrom, $deliveryTo);
        }

        $order->save();

        $return = new \stdClass();
        $return->orderId = $order->id;

        return $return;

    }


    /**
     * Создать заказ для неавторизованного пользователя
     *
     * @param OrderNewUserStoreRequest $request
     * @return JsonResponse
     */
    public function newUserStore(OrderNewUserStoreRequest $request): JsonResponse
    {
        $query = $request->input('query', false);

        // создаем нового пользователя
        $userData = $query['user'] ?? false;
        if (!$userData)
            return Error::empty('query.user');

        $user = new RegistrApiController();
        $user = $user->registrationFromOrder($request);

        if (!$user instanceof Model)
            return $this->sendError($user, ErrorCode::Wrong);


        // переносим корзину из cookies в БД
        $cart = new CartApiController();
        $cartId = $cart->store($request, true, $user->id);

        if (!is_numeric($cartId)) {
            $user->delete();
            return $this->sendError($cartId, ErrorCode::Wrong);
        }


        // переносим избранное из cookies в БД
        $favoriteData = $query['favorite'] ?? false;

        if ($favoriteData) {
            $favorite = new FavoriteApiController();
            $favorite = $favorite->importFavoriteFromCookiesNewUserOrder($request, $user->id);
            if (isset($favorite->getData()->data->error)) {
                $user->delete();
                return $this->sendError($favorite, ErrorCode::Wrong);
            }
        }


        // создаем новый заказ
        $orderData = $query['order'] ?? false;
        if (!$orderData) {
            $user->delete();
            return $this->sendError('something wrong', ErrorCode::Wrong);
        }

        $return = $this->store($request, true, $cartId, $user->id);
        $return->userId = $user->id;

        return $this->sendResponse($return);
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

        return $this->sendResponse(new OrderResource($order));
    }


    /**
     * Получить список способов оплат
     *
     * @return JsonResponse
     */
    public function payments(): JsonResponse
    {
        return $this->sendResponse(
            PaymentMethodResource::collection(
                PaymentMethod::where('active', true)->orderBy('id')->get()
            )
        );
    }


    /**
     * Получить список доступных статусов
     *
     * @return JsonResponse
     */
    public function statuses(): JsonResponse
    {
        return $this->sendResponse(OrderStatus::all());
    }
}
