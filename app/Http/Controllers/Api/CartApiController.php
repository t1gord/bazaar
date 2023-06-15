<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use Illuminate\Http\Request;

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
    public function store(Request $request): false|\stdClass
    {
        $query = $request->request->get('query');

        if(!$query) {
            return false;
        } else {
            $product_id = (isset($query['product_id'])) ? $query['product_id'] : null;
            $cart_id = (isset($query['cart_id'])) ? $query['cart_id'] : null;
            $quantity = (isset($query['quantity'])) ? $query['quantity'] : 1;
            $session_id = (isset($query['session_id'])) ? $query['session_id'] : null;

            if ($product_id == null or $session_id == null) {
                return false;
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

                $cart->save();

                $return = new \stdClass();
                $return->cart_id = $cart->cart_id;

                return $return;
            }
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request)
    {
        $query = $request->request->get('query');

        if(!$query) {
            return false;
        }

        $return = new \stdClass();

        if (isset($query['cart_id'])) {
            $carts = Cart::where('cart_id', $query['cart_id'])->with('product')->get();
        } elseif (isset($query['session_id'])) {
            $carts = Cart::where('session_id', $query['session_id'])->with('product')->get();
        } else {
            return false;
        }

        foreach ($carts as $id => $cart) {
            $return->items[$id] = collect($cart->product);
            $return->items[$id]['quantity'] = $cart->quantity;
        }

        return $return;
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
    public function update(Request $request, Cart $cart)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cart $cart)
    {
        //
    }
}
