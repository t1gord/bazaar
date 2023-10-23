<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Api\CartHelper;
use App\Helpers\Constants\ErrorCode;
use App\Http\Requests\CartShowRequest;
use App\Http\Requests\CartStoreRequest;
use App\Http\Resources\Cart\CartResource;
use App\Models\Cart;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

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
        $cart = CartHelper::add(
            productId: $request->input('query.productId'),
            quantity: $request->input('query.quantity'),
            userId: $request->input('query.userId'),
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
        $userId = $request->input('query.userId');
        $cartId = $request->input('query.cartId');

        $cookieCart = $request->cookie('cart') ?? $request->input('cookieCart');

        if ($cookieCart) {
            return $this->sendResponse([
                'items' => CartResource::collection(json_decode($cookieCart))
            ]);
        }

        return $this->sendResponse(CartHelper::getCard($userId, $cartId));
    }


    /**
     * Изменить количество товара в корзине / при 0 - удаляется
     *
     * @param CartStoreRequest $request
     * @return JsonResponse
     */
    public function change(CartStoreRequest $request): JsonResponse
    {
        $productId = $request->input('query.productId');
        $cartId = $request->input('query.cartId');
        $quantity = $request->input('query.quantity');
        $userId = $request->input('query.userId');


        $cartItem = CartHelper::recordExists(
            $productId,
            $userId,
            $cartId
        );

        if ($cartItem) {
            if ($quantity == 0) {
                $cartItem->delete();
            } else {
                $cartItem->quantity = $quantity;
                $cartItem->save();
            }

            return $this->sendResponse(CartHelper::getCard($userId, $cartItem->cart_id));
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

        $userId = $request->input('query.userId');
        $cartId = $request->input('query.cartId') ?? CartHelper::getCartId($userId);

        $cartRecords = CartHelper::getCard($userId, $cartId, true);

        if (!empty($cartRecords)) {
            try {
                Cart::destroy($cartRecords);
            } catch (\Exception $e) {
                return $this->sendError($e->getMessage(), code: $e->getCode());
            }
        }

        return $this->sendResponse('successful cleared');
    }
}
