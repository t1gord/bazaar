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
}
