<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Cart\CartResource;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Helpers\Api\CartHelper;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CartApiController extends Controller
{
    public function store(Request $request)
    {
        $query = $request->input('query');
        $cookieCart = $request->cookie('cart', false);

        if(!$query) {
            return response()->json('query is empty!');
        } else {
            $productId = $query['productId'] ?? false;
            $cartId = $query['cartId'] ?? false;
            $quantity = $query['quantity'] ?? false;
            $userId = $query['userId'] ?? false;


            /** START: Перенос товаров из корзины сессии в базу при регистрации */
            if ($cookieCart) {
                if (!$userId)
                    return response()->json('no user_id!');

                $i = 0;

                foreach (json_decode($cookieCart) as $cartItem) {
                    if ($i === 0) {
                        $cart = CartHelper::add(
                            cartId: false,
                            productId: $cartItem->id,
                            quantity: $cartItem->qnt,
                            userId: $userId
                        );

                        $cartId = $cart->cart_id;

                    } else {
                        CartHelper::add(
                            cartId: $cartId,
                            productId: $cartItem->id,
                            quantity: $cartItem->qnt,
                            userId: $userId
                        );
                    }

                    $i++;
                }

                return response()->json(['cartId]' => $cartId]);
            }
            /** END: Перенос товаров из корзины сессии в базу при регистрации */


            if (!$productId or !$userId) {
                return response()->json('userId / productId is null');
            } else {
                if ($quantity === false)
                    return response()->json('quantity not set');

                if ($quantity != abs($quantity))
                    return response()->json('quantity must be a positive number');

                $cart = CartHelper::recordExists(
                    $productId,
                    $userId
                );

                if ($cart !== null) {
                    $cart->quantity += $quantity;
                    $cart->save();
                } else {
                    if (!Product::find($productId))
                        return response()->json('this product does not exist');

                    CartHelper::add(
                        cartId: $cartId,
                        productId: $productId,
                        quantity: $quantity,
                        userId: $userId
                    );
                }

                return CartHelper::getCard($userId, $cartId);
            }
        }
    }


    public function show(Request $request): JsonResponse|AnonymousResourceCollection
    {
        $query = $request->input('query', false);
        $userId = $query['userId'] ?? false;
        $cartId = $query['cartId'] ?? false;
        $cookieCart = $request->cookie('cart', false);

        if(!$query) {
            if ($cookieCart) {
                return CartResource::collection(json_decode($cookieCart));
            }

            return response()->json('query is empty!');
        }

        return CartHelper::getCard($userId, $cartId);
    }


    public function change(Request $request): JsonResponse
    {
        $query = $request->input('query');

        if(!$query) {
            return response()->json('query is empty');
        } else {
            $productId = $query['productId'] ?? false;
            $cartId = $query['cartId'] ?? false;
            $quantity = $query['quantity'] ?? false;
            $userId = $query['userId'] ?? false;

            if (!$productId or !$userId) {
                return response()->json('productId / userId is null');
            } else {
                if ($quantity === false)
                    return response()->json('quantity not set');

                if ($quantity != abs($quantity))
                    return response()->json('quantity must be a positive number or zero');

                $cart = CartHelper::recordExists(
                    $productId,
                    $userId
                );

                if ($cart) {
                    if ($quantity == 0) {
                        $cart->delete();

                        return CartHelper::getCard($userId, $cartId);
                    }

                    $cart->quantity = $quantity;
                    $cart->save();

                    return CartHelper::getCard($userId, $cartId);
                } else {
                    return response()->json('такой записи в корзине не существует');
                }
            }
        }
    }


    public function clear(Request $request): JsonResponse
    {
        $query = $request->input('query');

        if(!$query)
            return response()->json('query is empty');

        $cartId = $query['cartId'] ?? false;
        $userId = $query['userId'] ?? false;

        if (!$cartId or !$userId)
            return response()->json('cartId / userId is null');

        $cartRecords = CartHelper::getCard($userId, $cartId, true);

        if (!empty($cartRecords)) {
            Cart::destroy($cartRecords);

            return response()->json('Cart is cleared');
        } else {
            return response()->json('Cart records not found');
        }
    }
}
