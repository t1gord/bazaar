<?php

namespace App\Helpers\Api;

use App\Models\Cart;

class CartHelper
{
    public static function recordExists($cart_id, $product_id, $session_id)
    {
        if ($cart_id == null)
            return null;

        return Cart::where('cart_id', $cart_id)
            ->where('product_id', $product_id)
            ->where('session_id', $session_id)
            ->first();
    }

    public static function check($input)
    {
        return (isset($input)) ? $input : null;
    }
}
