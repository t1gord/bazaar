<?php

namespace App\Helpers\Moysklad;

use App\Helpers\Constants\DeliveryType;
use App\Models\Order;
use Evgeek\Moysklad\Formatters\StdClassFormat;
use Evgeek\Moysklad\Http\GuzzleSenderFactory;
use Evgeek\Moysklad\MoySklad;
use stdClass;

/**
 * Вспомогательный класс для работы с Заказами покупателя в МойСклад
 */
class CustomerOrder
{
    /**
     * Метод создает Заказ покупателя в Мой Склад
     * @param object $organization
     * @param object $counterparty
     * @param Order $order
     * @return string|stdClass
     */
    public static function create(object $organization, object $counterparty, Order $order): string|stdClass
    {
        $ms = new MoySklad(
            credentials: [config('services.mysklad.login'), config('services.mysklad.password')],
            formatter: new StdClassFormat(),
            requestSenderFactory: new GuzzleSenderFactory(retries: 3, exceptionTruncateAt: 4000)
        );

        try {
            $body = new stdClass();
            $body->organization = $organization;
            $body->agent = $counterparty;
            $body->description = "Ссылка на заказа в админ-панели сайта:" .
                config('app.url') . "/panel/resource/order-resource/{$order->id}";
            $body->shipmentAddress = self::setShipmentAddress($order);

            return $ms->query()
                ->entity()
                ->customerorder()
                ->create($body);
        } catch (\Exception $e) {
            \Log::error($e->getMessage());
            return $e->getMessage();
        }
    }


    /**
     * @param $order
     * @return string
     */
    private static function setShipmentAddress($order): string
    {
        $delivery = $order->deliveryMethod;

        if ($delivery === null) {
            $deliveryData = "Способ доставки: Другие ТК.";
        } else {
            $deliveryData = "Способ доставки: {$order->deliveryMethod->delivery->title}. ";
            $deliveryData .= "Адрес: ";

            if ($delivery->postal_code)
                $deliveryData .= "{$delivery->postal_code}";

            if ($delivery->city)
                $deliveryData .= " г. {$delivery->city}";

            if ($delivery->street)
                $deliveryData .= ", {$delivery->street}";

            if ($delivery->house)
                $deliveryData .= ", $delivery->house";

            if ($delivery->flat)
                $deliveryData .= ", $delivery->flat";

            if ($delivery->comment)
                $deliveryData .= ". Комментарий к доставке: {$delivery->comment}";
        }


        return $deliveryData;
    }
}
