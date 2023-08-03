<?php

namespace App\Helpers\Api;

use App\Models\Cart;

class CartHelper
{
    public static function recordExists($cartId, $productId, $userId)
    {
        if (!$cartId)
            return null;

        return Cart::where('cart_id', $cartId)
            ->where('product_id', $productId)
            ->where('user_id', $userId)
            ->first();
    }


    public static function getCartId($userId) {
        $cart = Cart::where('user_id', $userId)->where('ordered', false)->first();
        if($cart !== null)
            return $cart->cart_id;

        return false;
    }


    public static function add($cartId, $productId, $quantity, $userId) {
        $cart = new Cart;
        $cart->product_id = $productId;
        $cart->quantity = $quantity;
        $cart->user_id = $userId;

        $cart->save();

        $cart = Cart::find($cart->id);

        if (!$cartId)
            $cartId = self::getCartId($userId);

        if (!$cartId) {
            $cart->cart_id = $cart->id;
        } else {
            $cart->cart_id = $cartId;
        }

        $cart->save();

        return $cart;
    }
}
