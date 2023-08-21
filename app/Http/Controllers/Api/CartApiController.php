<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Cart\CartResource;
use App\Models\Cart;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Helpers\Api\CartHelper;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CartApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse|CartResource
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

                return response()->json($cartId);
            }
            /** END: Перенос товаров из корзины сессии в базу при регистрации */


            if (!$productId or !$userId) {
                return response()->json('no user_id or product_id!');
            } else {
                $cart = CartHelper::recordExists(
                    $cartId,
                    $productId,
                    $userId
                );

                if ($cart !== null) {
                    $cart->quantity = $quantity;
                    $cart->save();
                } else {
                    $cart = CartHelper::add(
                        cartId: $cartId,
                        productId: $productId,
                        quantity: $quantity,
                        userId: $userId
                    );
                }

                return new CartResource($cart);
            }
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request)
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

        $cartQuery = Cart::query();

        if ($userId or $cartId) {
            if ($userId)
                $cartQuery = $cartQuery->where('user_id', $userId);

            if ($cartId)
                $cartQuery = $cartQuery->where('cart_id', $cartId);
        } else {
            return response()->json('userId and cartId is null');
        }

        $carts = $cartQuery->where('ordered', false)->with('product')->get();

        if (optional($carts->first())->cart_id) {
            return response()->json([
                'cartId' => $carts->first()->cart_id,
                'userId' => $carts->first()->user_id,
                'data' => CartResource::collection($carts)
            ]);
        }

        return response()->json(null);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cart $cart)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request): JsonResponse|CartResource
    {
        $query = $request->input('query');

        if(!$query) {
            return response()->json(false);
        } else {
            $productId = $query['productId'] ?? false;
            $cartId = $query['cartId'] ?? false;
            $quantity = $query['quantity'] ?? false;
            $userId = $query['userId'] ?? false;

            if (!$productId or !$userId) {
                return response()->json(false);
            } else {
                $cart = CartHelper::recordExists(
                    $cartId,
                    $productId,
                    $userId
                );

                if ($cart) {
                    $cart->quantity = $quantity;
                    $cart->save();

                    return new CartResource($cart);
                } else {
                    return response()->json(false);
                }
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request): JsonResponse
    {
        $query = $request->input('query');

        if(!$query) {
            return response()->json(false);
        } else {
            $productId = $query['productId'] ?? false;
            $cartId = $query['cartId'] ?? false;
            $userId = $query['userId'] ?? false;

            if (!$productId or !$userId or !$cartId)
                return response()->json(false);

            $cart = CartHelper::recordExists($cartId, $productId, $userId);

            if(!$cart)
                return response()->json(false);

            $cart->delete();

            return response()->json(true);
        }
    }
}
