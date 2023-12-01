<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Api\CartHelper;
use App\Helpers\Api\NewOrder;
use App\Helpers\Constants\ErrorCode;
use App\Http\Requests\OrderShowRequest;
use App\Http\Requests\OrderStoreRequest;
use App\Http\Requests\UserRequest;
use App\Http\Resources\Order\OrderListResource;
use App\Http\Resources\Order\OrderResource;
use App\Jobs\SendNewUserPasswordEmailJob;
use App\Models\Cart;
use App\Models\DeliveryMethod;
use App\Models\Order;
use App\Models\User;
use App\Services\MoySklad\MoySkladEntityService;
use Exception;
use Illuminate\Http\JsonResponse;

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
        $user = User::find($request->input('query.userId'));

        if (!$this->checkAccess($request, $user))
            return $this->sendError('Access denied', ErrorCode::Access, 403);


        $additional = $request->input('additional');

        $orders = Order::where('user_id', $user->id)
            ->with('status', 'carts')
            ->withCount('carts');

        // фильтрация по году создания
        if (isset($additional['filter']['year'])) {
            $orders = $orders->whereYear('created_at', '=', $additional['filter']['year']);
        }

        // фильтрация по статусу заказа
        if (isset($additional['filter']['status'])) {
            $orders = $orders->where('status_id', '=', $additional['filter']['status']);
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


        if (!$this->checkAccess($request, $order->user))
            return $this->sendError('Access denied', ErrorCode::Access, 403);


        return $this->sendResponse(new OrderResource($order));
    }


    /**
     * Создать заказ
     *
     * @param OrderStoreRequest $request
     * @param MoySkladEntityService $moySkladEntity
     * @return JsonResponse
     */
    public function store(OrderStoreRequest $request, MoySkladEntityService $moySkladEntity): JsonResponse
    {
        $user = User::find($request->input('query.userId'));

        if (!$this->checkAccess($request, $user))
            return $this->sendError('Access denied', ErrorCode::Access, 403);


        $cartId = $request->input('query.cartId');
        $paymentId = $request->input('query.paymentId');
        $deliveryMethodId = $request->input('query.deliveryMethodId');


        // создаем способ получения
        if ($deliveryMethodId === null) {
            $deliveryTo = $request->input('query.deliveryData.postalCode');
            $controller = new DeliveryMethodApiController();
            $deliveryMethodId = $controller->newFromOrder($request);
        } else {
            $deliveryTo = optional(DeliveryMethod::where('id', $deliveryMethodId)->first())->postal_code;
        }


        // переносим товары из корзины в заказ
        $cartItems = Cart::where('cart_id', $cartId)
            ->where('ordered', false)
            ->get();

        foreach ($cartItems as $item) {
            $item->ordered = true;
            $item->save();
        }


        return $this->sendResponse(
            new OrderResource(
                NewOrder::create($user->id, $cartId, $paymentId, $moySkladEntity, $deliveryMethodId, $deliveryTo)
            )
        );
    }


    /**
     * Создать заказ для неавторизованного пользователя
     *
     * @param OrderStoreRequest $request
     * @param MoySkladEntityService $moySkladEntity
     * @return JsonResponse
     */
    public function newUserStore(OrderStoreRequest $request, MoySkladEntityService $moySkladEntity): JsonResponse
    {
        $response = new \stdClass();

        // создаем нового пользователя
        $registerController = new RegistrApiController();
        $registrationResult = $registerController->registrationFromOrder($request);

        if (!isset($registrationResult['newUser']))
            return $registrationResult;

        /**
         * @var User $user
         */
        $user = $registrationResult['newUser'];
        $password = $registrationResult['password'];

        $response->user = $user;


        // переносим корзину из cookies в БД
        $cartId = CartHelper::importFromCookie($request->input('query.cookieCart'), $user->id);

        if (!$cartId) {
            $user->forceDelete();

            return $this->sendError(
                'Не удалось перенести товары из cookies в корзину',
                ErrorCode::Wrong
            );
        }


        // переносим избранное из cookies в БД
        if ($request->input('query.favorite')) {
            $favorite = new FavoriteApiController();
            $favorite = $favorite->importFavoriteFromCookiesNewUserOrder($request, $user->id);
            if (isset($favorite->getData()->data->error)) {
                $user->forceDelete();

                return $this->sendError($favorite, ErrorCode::Wrong);
            }
        }


        // создаем новый заказ
        $deliveryTo = $request->input('query.deliveryData.postalCode');
        $DeliveryMethodApiController = new DeliveryMethodApiController();
        $deliveryMethodId = $DeliveryMethodApiController->newFromOrder($request, $user->id);

        if ($deliveryMethodId instanceof Exception) {
            $user->forceDelete();

            return $this->sendError($deliveryMethodId->getMessage(), $deliveryMethodId->getCode());
        }

        $order = NewOrder::create(
            $user->id,
            $cartId,
            $request->input('query.paymentId'),
            $moySkladEntity,
            $deliveryMethodId,
            $deliveryTo
        );

        if ($order->id === null) {
            $user->forceDelete();

            return $this->sendError('The order could not be created', ErrorCode::Wrong);
        }

        SendNewUserPasswordEmailJob::dispatch($user, $password);

        $response->order = $order;


        return $this->sendResponse($response);
    }
}
