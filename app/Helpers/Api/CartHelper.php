<?php

namespace App\Helpers\Api;

use App\Http\Resources\Cart\CartResource;
use App\Models\Cart;
use Illuminate\Database\Eloquent\Model;

/**
 * Вспомогательные методы для работы с Корзиной
 */
class CartHelper
{
    /**
     * Выбирает из БД записи корзины пользователя по id корзины и id пользователя
     * @param int|null $userId
     * @param int|null $cartId
     * @param bool $clear
     * @return array
     */
    public static function getCard(int $userId = null, int $cartId = null, bool $clear = false): array
    {
        $cartQuery = Cart::query();

        if ($userId !== null) {
            $cartQuery = $cartQuery->where('user_id', $userId);
        }

        if ($cartId !== null) {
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
     * Проверят на наличие в корзине записи (id товара, id пользователя, id корзины, не в заказе)
     * @param int $productId
     * @param int $userId
     * @param int|null $cartId
     * @return Cart|null
     */
    public static function recordExists(int $productId, int $userId, int $cartId = null): Cart|null
    {
        $cartItem = Cart::query()
            ->where('product_id', $productId)
            ->where('user_id', $userId)
            ->where('ordered', false);

        if ($cartId)
            $cartItem = $cartItem->where('cart_id', $cartId);

        return $cartItem->first();
    }


    /**
     * Получить id корзины пользователя
     * @param int $userId
     * @return int|null
     */
    public static function getCartId(int $userId): int|null
    {
        $cart = Cart::query()
            ->where('user_id', $userId)
            ->where('ordered', false)
            ->first();

        return optional($cart)->cart_id;
    }


    /**
     * Добавить запись в таблицу carts
     * @param int $productId
     * @param int $quantity
     * @param int $userId
     * @param int|null $cartId
     * @return Cart|Model
     */
    public static function add(int $productId, int $quantity, int $userId, int $cartId = null): Model|Cart
    {

        if ($cartId === null)
            $cartId = self::getCartId($userId);


        if ($cartId === null) {

            $cart = Cart::updateOrCreate(
                ['user_id' => $userId, 'ordered' => false, 'product_id' => $productId],
                ['quantity' => $quantity]
            );

            if ($cart->cart_id === null) {
                $cart->cart_id = $cart->id;
                $cart->save();
            }

            return $cart;
        } else {

            return Cart::updateOrCreate(
                ['cart_id' => $cartId, 'user_id' => $userId, 'ordered' => false, 'product_id' => $productId],
                ['quantity' => $quantity]
            );
        }
    }


    /**
     * Импортирует в БД записи из массива с данными о корзине, полученного из cookies
     * @param array $cookieCart
     * @param int $userId
     * @return int|null
     */
    public static function importFromCookie(array $cookieCart, int $userId): ?int
    {
        $cartId = null;

        if (!empty($cookieCart)) {

            $i = 0;
            foreach ($cookieCart as $cartItem) {
                $cart = CartHelper::add(
                    productId: (int)$cartItem['id'],
                    quantity: (int)$cartItem['qnt'],
                    userId: $userId,
                    cartId: (int)$cartId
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
