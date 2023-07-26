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

        if(!$query) {
            return response()->json(false);
        } else {
            $product_id = $query['product_id'] ?? false;
            $cart_id = $query['cart_id'] ?? false;
            $quantity = $query['quantity'] ?? false;
            $user_id = $query['user_id'] ?? false;


            /** START: Перенос товаров из корзины сессии в базу при регистрации */
            if (isset($query['products']) and is_array($query['products'])) {
                if (!$user_id)
                    return response()->json(false);

                $i = 0;

                foreach ($query['products'] as $productId => $productQuantity) {
                    if ($i === 0) {
                        $cart = CartHelper::add(
                            cart_id: false,
                            product_id: $productId,
                            quantity: $productQuantity,
                            user_id: $user_id
                        );

                        $cart_id = $cart->cart_id;

                    } else {
                        CartHelper::add(
                            cart_id: $cart_id,
                            product_id: $productId,
                            quantity: $productQuantity,
                            user_id: $user_id
                        );
                    }

                    $i++;
                }

                return response()->json($cart_id);
            }
            /** END: Перенос товаров из корзины сессии в базу при регистрации */


            if (!$product_id or !$user_id) {
                return response()->json(false);
            } else {
                $cart = CartHelper::recordExists(
                    $cart_id,
                    $product_id,
                    $user_id
                );

                if ($cart !== null) {
                    $cart->quantity = $quantity;
                    $cart->save();
                } else {
                    $cart = CartHelper::add(
                        cart_id: $cart_id,
                        product_id: $product_id,
                        quantity: $quantity,
                        user_id: $user_id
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
        $cookieCart = $request->cookie('cart', false);

        if(!$query) {
            if ($cookieCart) {
                return CartResource::collection(json_decode($cookieCart));
            }

            return response()->json(false);
        }

        if (isset($query['user_id'])) {
            $carts = Cart::where('user_id', $query['user_id'])->where('ordered', false)->with('product')->get();
        } elseif (isset($query['cart_id'])) {
            $carts = Cart::where('cart_id', $query['cart_id'])->where('ordered', false)->with('product')->get();
        } else {
            return response()->json(false);
        }

        return CartResource::collection($carts);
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
            $product_id = $query['product_id'] ?? false;
            $cart_id = $query['cart_id'] ?? false;
            $quantity = $query['quantity'] ?? false;
            $user_id = $query['user_id'] ?? false;

            if (!$product_id or !$user_id) {
                return response()->json(false);
            } else {
                $cart = CartHelper::recordExists(
                    $cart_id,
                    $product_id,
                    $user_id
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
            $product_id = $query['product_id'] ?? false;
            $cart_id = $query['cart_id'] ?? false;
            $user_id = $query['user_id'] ?? false;

            if (!$product_id or !$user_id or !$cart_id)
                return response()->json(false);

            $cart = CartHelper::recordExists($cart_id, $product_id, $user_id);

            if(!$cart)
                return response()->json(false);

            $cart->delete();

            return response()->json(true);
        }
    }
}
