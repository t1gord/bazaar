<?php

namespace App\Helpers\Api;

use App\Enums\OrderStatus;
use App\Helpers\RussianPost;
use App\Models\Order;

class NewOrder
{
    /**
     * @param $userId
     * @param $cartId
     * @param $paymentId
     * @param $deliveryMethodId
     * @param $deliveryTo
     * @return Order
     */
    public static function create($userId, $cartId, $paymentId, $deliveryMethodId, $deliveryTo): Order
    {
        $order = new Order;
        $order->cart_id = $cartId;
        $order->user_id = $userId;
        $order->payment_method_id = $paymentId;
        $order->delivery_method_id = $deliveryMethodId;
        $order->status_id = OrderStatus::NEW->id();

        if ($deliveryTo) {
            $deliveryFrom = 101000; //TODO: убрать в хуки, добавлять дату доставки на этом этапе и получать из Мой Склад, после отправки заказа
            $order->delivery_date = RussianPost::period($deliveryFrom, $deliveryTo);
        }

        $order->save();

        return $order;
    }
}
