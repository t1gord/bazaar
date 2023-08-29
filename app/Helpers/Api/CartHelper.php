<?php

namespace App\Helpers\Api;

use App\Http\Resources\Cart\CartResource;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\JsonResponse;

class CartHelper
{
    public static function getCard($userId, $cartId, $clear = false): array|JsonResponse
    {
        $cartQuery = Cart::query();

        if ($userId or $cartId) {
            if ($userId) {
                $cartQuery = $cartQuery->where('user_id', $userId);
            } else {
                $cartQuery = $cartQuery->where('cart_id', $cartId);
            }
        } else {
            return response()->json('userId and cartId is null');
        }

        if ($clear) {
            return $cartQuery->where('ordered', false)->pluck('id')->toArray();
        }

        $carts = $cartQuery->where('ordered', false)->orderBy('id')->with('product')->get();

        if (optional($carts->first())->cart_id) {
            return response()->json([
                'cartId' => $carts->first()->cart_id,
                'userId' => $carts->first()->user_id,
                'data' => CartResource::collection($carts)
            ]);
        }

        return response()->json(['data' => null]);
    }


    public static function recordExists($productId, $userId)
    {
        return Cart::where('product_id', $productId)
            ->where('user_id', $userId)
            ->where('ordered', false)
            ->first();
    }


    public static function getCartId($userId)
    {
        $cart = Cart::where('user_id', $userId)->where('ordered', false)->first();
        if ($cart !== null)
            return $cart->cart_id;

        return false;
    }


    public static function add($cartId, $productId, $quantity, $userId)
    {
        if (!$cartId)
            $cartId = self::getCartId($userId);

        if (!$cartId) {
//            $quantity = self::checkAvailableQuantity(0, $quantity, $productId);

            $cart =  Cart::updateOrCreate(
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
}
