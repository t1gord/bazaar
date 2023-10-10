<?php

namespace App\Http\Controllers\Api;

use App\Enums\OrderStatus;
use App\Helpers\Constants\ErrorCode;
use App\Helpers\Error;
use App\Helpers\RussianPost;
use App\Http\Requests\OrderNewUserStoreRequest;
use App\Http\Requests\OrderShowRequest;
use App\Http\Requests\OrderStoreRequest;
use App\Http\Requests\UserRequest;
use App\Http\Resources\PaymentMethodResource;
use App\Http\Resources\User\OrderListResource;
use App\Http\Resources\User\OrderResource;
use App\Models\Cart;
use App\Models\Order;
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


    public function store(OrderStoreRequest $request, $cartId = null, $userId = null)
    {
        $userId = $userId ?? $request->input('query.userId');
        $cartId = $cartId ?? $request->input('query.cartId');
        $paymentId = $request->input('query.paymentId');
        $deliveryMethodId = $request->input('query.deliveryMethodId');


        // создаем способ получения
        if (!$deliveryMethodId) {
            $controller = new DeliveryMethodApiController();
            $deliveryMethodId = $controller->action($request, true, $userId); // TODO: убрать аттрибуты $order и $userId, достаточно 'query.delivery'
        }


        // переносим товары из корзины в заказ
        $cartItems = Cart::where('cart_id', $cartId)
            ->where('ordered', false)
            ->get();

        foreach ($cartItems as $item) {
            $item->ordered = true;
            $item->save();
        }


        // создаем новый заказ
        $order = new Order;
        $order->cart_id = $cartId;
        $order->user_id = $userId;
        $order->payment_method_id = $paymentId;
        $order->delivery_method_id = $deliveryMethodId;
        $order->status_id = OrderStatus::NEW->id();

        $deliveryFrom = 101000; //TODO: убрать в хуки, добавлять дату доставки на этом этапе и получать из Мой Склад, после отправки заказа
        $deliveryTo = $query['deliveryToIndex'] ?? false; // TODO: получать методом из api Почты или СДЕК по адресу

        if ($deliveryTo) {
            $order->delivery_date = RussianPost::period($deliveryFrom, $deliveryTo);
        }

        $order->save();

        if ($request->input('query.user')) {
            return $order;
        } else {
            return $this->sendResponse(new OrderResource($order));
        }

    }


    /**
     * Создать заказ для неавторизованного пользователя
     *
     * @param OrderStoreRequest $request
     * @return JsonResponse
     */
    public function newUserStore(OrderStoreRequest $request): JsonResponse
    {
        $response = new \stdClass();


        // создаем нового пользователя
        $user = new RegistrApiController();
        $user = $user->registrationFromOrder($request);

        if (!$user instanceof Model)
            return $this->sendError($user, ErrorCode::Wrong);

        $response->user = $user;


        // переносим корзину из cookies в БД
        $cart = new CartApiController();
        $cartId = $cart->store($request, true, $user->id);

        if (!is_numeric($cartId)) {
            $user->delete();
            return $this->sendError($cartId, ErrorCode::Wrong);
        }


        // переносим избранное из cookies в БД
        if ($request->input('query.favorite')) {
            $favorite = new FavoriteApiController();
            $favorite = $favorite->importFavoriteFromCookiesNewUserOrder($request, $user->id);
            if (isset($favorite->getData()->data->error)) {
                $user->delete();
                return $this->sendError($favorite, ErrorCode::Wrong);
            }
        }


        // создаем новый заказ
        if (!$request->input('query.order')) {
            $user->delete();
            return $this->sendError('something wrong', ErrorCode::Wrong);
        }

        $order = $this->store($request, true, $cartId, $user->id);

        $response->order = $order;


        return $this->sendResponse($response);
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
