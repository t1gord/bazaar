<?php

namespace App\Helpers\Api;

use App\Enums\OrderStatusEnum;
use App\Helpers\Constants\MoyskladCustomerType;
use App\Helpers\Moysklad\Counterparty;
use App\Helpers\Moysklad\CustomerOrder;
use App\Helpers\Moysklad\Organization;
use App\Helpers\RussianPost;
use App\Models\Order;
use App\Models\User;
use App\Services\MoySklad\MoySkladEntityService;

/**
 * Вспомогательный класс для работы с новым заказом
 */
class NewOrder
{
    /**
     * Создает новый заказ в БД и отправляет его в Мой Склад
     * @param int $userId
     * @param int $cartId
     * @param int $paymentId
     * @param MoySkladEntityService $moySkladEntity
     * @param int|null $deliveryMethodId
     * @param string|null $deliveryTo
     * @return Order
     */
    public static function create(
        int    $userId,
        int    $cartId,
        int    $paymentId,
        MoySkladEntityService $moySkladEntity,
        int    $deliveryMethodId = null,
        string $deliveryTo = null
    ): Order
    {
        $order = new Order;
        $order->cart_id = $cartId;
        $order->user_id = $userId;
        $order->payment_method_id = $paymentId;
        $order->delivery_method_id = $deliveryMethodId;
        $order->status_id = OrderStatusEnum::NEW->id();

        if ($deliveryTo !== null) {
            $deliveryFrom = 101000; //TODO: убрать в хуки, добавлять дату доставки на этом этапе и получать из Мой Склад, после отправки заказа
            $order->delivery_date = RussianPost::period($deliveryFrom, $deliveryTo);
        }

        $order->save();

        if ($order->id !== null && config('services.mysklad.createOrder') === true) {
            $myskladOrder = self::createMoyskladOrder($userId, $order, $moySkladEntity);

            $order->update(['uuid' => $myskladOrder->id]);
        }


        return $order;
    }


    /**
     * Создает заказ в Мой Склад
     *
     * @param int $userId
     * @param Order $order
     * @param MoySkladEntityService $moySkladEntity
     * @return \stdClass|string
     */
    private static function createMoyskladOrder(int $userId, Order $order, MoySkladEntityService $moySkladEntity)
    {
        $user = User::find($userId);
        $counterpartyId = $user->moysklad_id;
        $counterparty = false;

        /**
         * Получаем мета-данные контрагента
         */
        // существующего
        if ($counterpartyId) {
            $counterparty = $moySkladEntity->getCounterparty($counterpartyId);
        }

        // создание нового
        if (!$counterparty) {
            $counterparty = $moySkladEntity->createCounterparty(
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
        $organization = $moySkladEntity->getOrganization();


        /**
         * Создаем заказ
         */
        return $moySkladEntity->createCustomerOrder($organization, $counterparty, $order);
    }
}
