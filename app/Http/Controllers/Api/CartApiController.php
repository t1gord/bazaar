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
            $product_id = CartHelper::check($query['product_id']);
            $cart_id = CartHelper::check($query['cart_id']);
            $quantity = CartHelper::check($query['quantity']);
            $session_id = CartHelper::check($query['session_id']);

            if ($product_id == null or $session_id == null) {
                return response()->json(false);
            } else {

                $cart = CartHelper::recordExists(
                    $cart_id,
                    $product_id,
                    $session_id
                );

                if ($cart) {
                    $cart->quantity = $quantity;
                } else {
                    $cart = new Cart;
                    $cart->product_id = $product_id;
                    $cart->quantity = $quantity;
                    $cart->session_id = $session_id;

                    $cart->save();

                    $cart = Cart::find($cart->id);

                    if ($cart_id === null) {
                        $cart->cart_id = $cart->id;
                    } else {
                        $cart->cart_id = $cart_id;
                    }
                }

                $cart->save();

                return new CartResource($cart);
            }
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request): JsonResponse|AnonymousResourceCollection
    {
        $query = $request->input('query');

        if(!$query) {
            return response()->json(false);
        }

        if (isset($query['cart_id'])) {
            $carts = Cart::where('cart_id', $query['cart_id'])->with('product')->get();
        } elseif (isset($query['session_id'])) {
            $carts = Cart::where('session_id', $query['session_id'])->with('product')->get();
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
            $product_id = CartHelper::check($query['product_id']);
            $cart_id = CartHelper::check($query['cart_id']);
            $quantity = CartHelper::check($query['quantity']);
            $session_id = CartHelper::check($query['session_id']);

            if ($product_id == null or $session_id == null) {
                return response()->json(false);
            } else {
                $cart = CartHelper::recordExists(
                    $cart_id,
                    $product_id,
                    $session_id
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
            $product_id = CartHelper::check($query['product_id']);
            $cart_id = CartHelper::check($query['cart_id']);
            $session_id = CartHelper::check($query['session_id']);

            if ($product_id == null or $session_id == null or $cart_id == null)
                return response()->json(false);

            $cart = CartHelper::recordExists($cart_id, $product_id, $session_id);

            if(!$cart)
                return response()->json(false);

            $cart->delete();

            return response()->json(true);
        }
    }
}
