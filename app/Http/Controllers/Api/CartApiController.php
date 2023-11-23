<?php

namespace App\Http\Controllers\Api;

use App\Actions\GetAuthorizedUser;
use App\Helpers\Api\CartHelper;
use App\Helpers\Constants\ErrorCode;
use App\Http\Requests\CartShowRequest;
use App\Http\Requests\CartStoreRequest;
use App\Http\Resources\Cart\CartResource;
use App\Models\Cart;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class CartApiController extends ApiController
{
    /**
     * Добавить товар в корзину
     *
     * @param CartStoreRequest $request
     * @return JsonResponse
     */
    public function store(CartStoreRequest $request): JsonResponse
    {
        $user = User::find($request->input('query.userId'));

        if (!$this->checkAccess($request, $user))
            return $this->sendError('Access denied', ErrorCode::Access, 403);

            CartHelper::add(
                productId: $request->input('query.productId'),
                quantity: $request->input('query.quantity'),
                userId: $user->id,
                cartId: $request->input('query.cartId')
            );

        return $this->sendResponse(
            CartHelper::getCard($request->input('query.userId'), $request->input('query.cartId'))
        );
    }


    /**
     * Получить корзину
     *
     * @param CartShowRequest $request
     * @return JsonResponse
     */
    public function show(CartShowRequest $request): JsonResponse
    {
        $user = User::find($request->input('query.userId'));
        $cartId = $request->input('query.cartId');


        if (!$this->checkAccess($request, $user))
            return $this->sendError('Access denied', ErrorCode::Access, 403);


        $cookieCart = $request->cookie('cart') ?? $request->input('cookieCart');

        if ($cookieCart) {
            return $this->sendResponse([
                'items' => CartResource::collection(json_decode($cookieCart))
            ]);
        }

        return $this->sendResponse(CartHelper::getCard($user->id, $cartId));
    }


    /**
     * Изменить количество товара в корзине / при 0 - удаляется
     *
     * @param CartStoreRequest $request
     * @return JsonResponse
     */
    public function change(CartStoreRequest $request): JsonResponse
    {
        $user = User::find($request->input('query.userId'));

        if (!$this->checkAccess($request, $user))
            return $this->sendError('Access denied', ErrorCode::Access, 403);


        $productId = $request->input('query.productId');
        $cartId = $request->input('query.cartId');
        $quantity = $request->input('query.quantity');


        $cartItem = CartHelper::recordExists(
            $productId,
            $user->id,
            $cartId
        );

        if ($cartItem) {
            if ($quantity == 0) {
                $cartItem->delete();
            } else {
                $cartItem->quantity = $quantity;
                $cartItem->save();
            }

            return $this->sendResponse(CartHelper::getCard($user->id, $cartItem->cart_id));
        } else {
            return $this->sendError('There is no such item in cart', code: ErrorCode::Exists);
        }


    }


    /**
     * Очистить корзину
     *
     * @param CartShowRequest $request
     * @return JsonResponse
     */
    public function clear(CartShowRequest $request): JsonResponse
    {
        $user = User::find($request->input('query.userId'));

        if (!$this->checkAccess($request, $user))
            return $this->sendError('Access denied', ErrorCode::Access, 403);
        

        $cartId = $request->input('query.cartId') ?? CartHelper::getCartId($user->id);

        $cartRecords = CartHelper::getCard($user->id, $cartId, true);

        if (!empty($cartRecords)) {
            try {
                Cart::destroy($cartRecords);
            } catch (\Exception $e) {
                return $this->sendError($e->getMessage(), code: $e->getCode());
            }
        }

        return $this->sendResponse('successful cleared');
    }


    /**
     * @param $request
     * @param User $user
     * @return bool
     */
    public function checkAccess($request, User $user): bool
    {
        $authorizedUser = GetAuthorizedUser::handle($request);

        if ($authorizedUser->id !== $user->id) {
            return false;
        }

        return true;
    }
}
