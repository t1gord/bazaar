<?php

namespace App\Helpers\Api;

use App\Models\Cart;

class CartHelper
{
    public static function recordExists($cart_id, $product_id, $user_id)
    {
        if (!$cart_id)
            return null;

        return Cart::where('cart_id', $cart_id)
            ->where('product_id', $product_id)
            ->where('user_id', $user_id)
            ->first();
    }


    public static function getCartId($user_id) {
        $cart = Cart::where('user_id', $user_id)->where('ordered', false)->first();
        if($cart !== null)
            return $cart->cart_id;

        return false;
    }


    public static function add($cart_id, $product_id, $quantity, $user_id) {
        $cart = new Cart;
        $cart->product_id = $product_id;
        $cart->quantity = $quantity;
        $cart->user_id = $user_id;

        $cart->save();

        $cart = Cart::find($cart->id);

        if (!$cart_id)
            $cart_id = self::getCartId($user_id);

        if (!$cart_id) {
            $cart->cart_id = $cart->id;
        } else {
            $cart->cart_id = $cart_id;
        }

        $cart->save();

        return $cart;
    }
}
