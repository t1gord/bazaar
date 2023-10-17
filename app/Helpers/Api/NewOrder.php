<?php

namespace App\Helpers\Api;

use App\Enums\OrderStatus;
use App\Enums\UserType;
use App\Helpers\Constants\MoyskladCustomerType;
use App\Helpers\Moysklad\Counterparty;
use App\Helpers\Moysklad\CustomerOrder;
use App\Helpers\Moysklad\Organization;
use App\Helpers\RussianPost;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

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

        if (config('services.mysklad.createOrder') === true)
            self::createMoyskladOrder($userId, $order);

        return $order;
    }


    /**
     * @param $userId
     * @param Order $order
     * @return void
     */
    private static function createMoyskladOrder($userId, Order $order): void
    {
        $user = User::find($userId);
        $counterpartyId = $user->moysklad_id;
        $counterparty = false;

        /**
         * Получаем мета-данные контрагента
         */
        // существующего
        if ($counterpartyId) {
            $counterparty = Counterparty::get($counterpartyId);
        }

        // создание нового
        if (!$counterparty) {
            $counterparty = Counterparty::create(
                $user->name,
                $user->email,
                $user->phone_number,
                ($user->type) ? MoyskladCustomerType::LEGAL : MoyskladCustomerType::INDIVIDUAL,
                ($user->type) ? $order->deliveryMethod->user_inn : ''
            );

            $user->moysklad_id = $counterparty->id;
            $user->save();
        }


        /**
         * Получаем мета-данные юр лица
         */
        $organization = Organization::get();


        /**
         * Создаем заказ
         */
        CustomerOrder::create($organization, $counterparty, $order);
    }
}
