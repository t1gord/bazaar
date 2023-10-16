<?php

namespace App\Helpers\Api;

use App\Http\Resources\Cart\CartResource;
use App\Models\Cart;
use App\Models\Product;

class CartHelper
{
    /**
     * @param $userId
     * @param $cartId
     * @param bool $clear
     * @return array
     */
    public static function getCard($userId, $cartId, bool $clear = false): array
    {
        $cartQuery = Cart::query();

        if ($userId) {
            $cartQuery = $cartQuery->where('user_id', $userId);
        } else {
            $cartQuery = $cartQuery->where('cart_id', $cartId);
        }

        if ($clear) {
            return $cartQuery->where('ordered', false)->pluck('id')->toArray();
        }

        $carts = $cartQuery->where('ordered', false)->orderBy('id')->with('product')->get();

        if (optional($carts->first())->cart_id) {
            return [
                'cartId' => $carts->first()->cart_id,
                'userId' => $carts->first()->user_id,
                'items' => CartResource::collection($carts)
            ];
        }

        return [];
    }


    /**
     * @param $productId
     * @param $userId
     * @param $cartId
     * @return Cart|null
     */
    public static function recordExists($productId, $userId, $cartId = null): Cart|null
    {
        $cartItem = Cart::where('product_id', $productId)
            ->where('user_id', $userId)
            ->where('ordered', false);

        if ($cartId)
            $cartItem = $cartItem->where('cart_id', $cartId);

        return $cartItem->first();
    }


    /**
     * @param $userId
     * @return int|null
     */
    public static function getCartId($userId): int|null
    {
        $cart = Cart::where('user_id', $userId)->where('ordered', false)->first();

        return optional($cart)->cart_id;
    }


    public static function add($cartId, $productId, $quantity, $userId)
    {
        if (!$cartId)
            $cartId = self::getCartId($userId);

        if (!$cartId) {
//            $quantity = self::checkAvailableQuantity(0, $quantity, $productId);

            $cart = Cart::updateOrCreate(
                ['user_id' => $userId, 'ordered' => false, 'product_id' => $productId],
                ['quantity' => $quantity]
            );

            if (!$cart->cart_id) {
                $cart->cart_id = $cart->id;
                $cart->save();
            }

            return $cart;
        } else {
//            $quantity = self::checkAvailableQuantity(Cart::find($cartId)->quantity, $quantity, $productId);

            return Cart::updateOrCreate(
                ['cart_id' => $cartId, 'user_id' => $userId, 'ordered' => false, 'product_id' => $productId],
                ['quantity' => $quantity]
            );
        }
    }


    public static function checkAvailableQuantity($cartQuantity, $quantity, $productId)
    {
        if (($cartQuantity + $quantity) > CatalogHelper::countProductInStock(Product::find($productId))) {
            return $quantity;
        } else {
            return $cartQuantity + $quantity;
        }
    }


    public static function importFromCookie($cookieCart, $userId)
    {
        $cartId = false;

        if ($cookieCart) {
            if (!is_array($cookieCart)) {
                return false;
            }

            $i = 0;
            foreach ($cookieCart as $cartItem) {
                $cart = CartHelper::add(
                    cartId: $cartId,
                    productId: $cartItem['id'],
                    quantity: $cartItem['qnt'],
                    userId: $userId
                );

                if ($i === 0) {
                    $cartId = $cart->cart_id;
                }

                $i++;
            }
        }

        return $cartId;
    }
}
