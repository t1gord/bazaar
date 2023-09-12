<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Error;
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
    public function store(Request $request, $order = false, $userId = false)
    {
        $query = $request->input('query');
        if ($order)
            $query = $query['cart'] ?? false;

        $cookieCart = $query['cookieCart'] ?? false;

        if (!$query) {
            return response()->json([
                'ok' => false,
                'data' => ['error' => 'query is empty']
            ]);
        } else {
            $productId = $query['productId'] ?? false;
            $cartId = $query['cartId'] ?? false;
            $quantity = $query['quantity'] ?? false;

            if (!$userId)
                $userId = $query['userId'] ?? false;


            /** START: Перенос товаров из корзины сессии в базу при авторизации */
            if ($cookieCart) {
                if (!$userId) {
                    return response()->json([
                        'ok' => false,
                        'data' => ['error' => 'userId is null']
                    ]);
                }

                $cookieCart = json_decode($cookieCart);

                if (!is_array($cookieCart)) {
                    return response()->json([
                        'ok' => false,
                        'data' => ['error' => 'cookieCart must be an array']
                    ]);
                }

                $i = 0;

                foreach ($cookieCart as $cartItem) {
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

                if ($order)
                    return $cartId;

                return response()->json(['cartId' => $cartId]);
            }
            /** END: Перенос товаров из корзины сессии в базу при регистрации */


            if (!$productId or !$userId) {
                return response()->json([
                    'ok' => false,
                    'data' => ['error' => 'userId / productId is null']
                ]);
            } else {
                if ($quantity === false) {
                    return response()->json([
                        'ok' => false,
                        'data' => ['error' => 'quantity not set']
                    ]);
                }

                if ($quantity != abs($quantity)) {
                    return response()->json([
                        'ok' => false,
                        'data' => ['error' => 'quantity must be a positive number']
                    ]);
                }

                if (!Product::find($productId)) {
                    return response()->json([
                        'ok' => false,
                        'data' => ['error' => 'this product does not exist']
                    ]);
                }


                $cart = CartHelper::add(
                    cartId: $cartId,
                    productId: $productId,
                    quantity: $quantity,
                    userId: $userId
                );


                return CartHelper::getCard($userId, $cart->cart_id);
            }
        }
    }


    public function show(Request $request): JsonResponse|AnonymousResourceCollection
    {
        $query = $request->input('query', false);
        $userId = $query['userId'] ?? false;
        $cartId = $query['cartId'] ?? false;
        $cookieCart = $request->cookie('cart', false);

        if (!$query) {
            if ($cookieCart) {
                return CartResource::collection(json_decode($cookieCart));
            }

            return response()->json([
                'ok' => false,
                'data' => ['error' => 'query is empty']
            ]);
        }

        return CartHelper::getCard($userId, $cartId);
    }


    public function change(Request $request): JsonResponse
    {
        $query = $request->input('query');

        if (!$query) {
            return response()->json([
                'ok' => false,
                'data' => ['error' => 'query is empty']
            ]);
        } else {
            $productId = $query['productId'] ?? false;
            $cartId = $query['cartId'] ?? false;
            $quantity = $query['quantity'] ?? false;
            $userId = $query['userId'] ?? false;

            if (!$productId or !$userId) {
                return response()->json([
                    'ok' => false,
                    'data' => ['error' => 'productId / userId is null']
                ]);
            } else {
                if ($quantity === false) {
                    return response()->json([
                        'ok' => false,
                        'data' => ['error' => 'quantity not set']
                    ]);
                }

                if ($quantity != abs($quantity)) {
                    return response()->json([
                        'ok' => false,
                        'data' => ['error' => 'quantity must be a positive number or zero']
                    ]);
                }

//                if ($quantity > CatalogHelper::countProductInStock(Product::find($productId))) {
//                    return response()->json([
//                        'ok' => false,
//                        'data' => ['error' => 'quantity more than available in stock']
//                    ]);
//                }

                $cart = CartHelper::recordExists(
                    $productId,
                    $userId
                );

                if ($cart) {
                    if ($quantity == 0) {
                        $cart->delete();

                        return CartHelper::getCard($userId, $cart->cart_id);
                    }

                    $cart->quantity = $quantity;
                    $cart->save();

                    return CartHelper::getCard($userId, $cartId);
                } else {
                    return response()->json([
                        'ok' => false,
                        'data' => ['error' => 'there is no such entry in the cart']
                    ]);
                }
            }
        }
    }


    public function clear(Request $request): JsonResponse
    {
        $query = $request->input('query');

        if (!$query) {
            return response()->json([
                'ok' => false,
                'data' => ['error' => 'query is empty']
            ]);
        }


        $userId = $query['userId'] ?? false;

        if (!$userId) {
            return response()->json([
                'ok' => false,
                'data' => ['error' => 'userId is null']
            ]);
        }

        $cartId = $query['cartId'] ?? (CartHelper::getCartId($userId) ?? false);

        if (!$cartId) {
            return response()->json([
                'ok' => false,
                'data' => ['error' => 'no opened cart for this user']
            ]);
        }

        $cartRecords = CartHelper::getCard($userId, $cartId, true);

        if (!empty($cartRecords)) {
            Cart::destroy($cartRecords);

            return response()->json(['ok' => true]);
        } else {
            return response()->json([
                'ok' => false,
                'data' => ['error' => 'Cart records not found']
            ]);
        }
    }
}
