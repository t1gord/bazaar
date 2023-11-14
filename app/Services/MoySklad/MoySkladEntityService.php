<?php

namespace App\Services\MoySklad;

use App\Helpers\Constants\MoyskladCustomerType;
use App\Models\Order;
use stdClass;

class MoySkladEntityService extends MoySkladService
{
    /**
     * Метод для получения контрагента в МойСклад по его id
     * @param string $counterpartyId
     * @return false|stdClass
     */
    public function getCounterparty(string $counterpartyId): false|stdClass
    {
        try {
            return $this->moySklad->query()
                ->entity()
                ->method('counterparty')
                ->byId($counterpartyId)
                ->get();
        } catch (\Exception $e) {
            \Log::error($e->getMessage());
            return false;
        }
    }


    /**
     * Метод для создания контрагента в МойСклад
     * @param string $name
     * @param string $email
     * @param string $phone
     * @param string $type
     * @param string $inn
     * @return false|stdClass
     */
    public function createCounterparty(
        string $name,
        string $email = '',
        string $phone = '',
        string $type = MoyskladCustomerType::INDIVIDUAL,
        string $inn = ''
    ): false|stdClass
    {
        $data = [
            'shared' => true,
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'companyType' => $type
        ];

        if ($type == MoyskladCustomerType::LEGAL or $type == MoyskladCustomerType::ENTREPRENEUR) {
            $data['inn'] = $inn;
        }

        try {
            return $this->moySklad->query()
                ->entity()
                ->method('counterparty')
                ->send('POST', $data);
        } catch (\Exception $e) {
            \Log::error($e->getMessage());
            return false;
        }
    }


    /**
     * Получить объект компании для которой создавать заказы
     * @return false|stdClass
     */
    public function getOrganization(): false|stdClass
    {
        try {
            return $this->moySklad->query()
                ->entity()
                ->method('organization')
                ->byId(config('services.mysklad.organization'))
                ->get();
        } catch (\Exception $e) {
            \Log::error($e->getMessage());
            return false;
        }
    }


    /**
     * Метод создает Заказ покупателя в Мой Склад
     * @param object $organization
     * @param object $counterparty
     * @param Order $order
     * @return string|stdClass
     */
    public function createCustomerOrder(object $organization, object $counterparty, Order $order): string|stdClass
    {
        try {
            $body = new stdClass();
            $body->organization = $organization;
            $body->agent = $counterparty;
            $body->description = "Ссылка на заказа в админ-панели сайта:" .
                config('app.url') . "/panel/resource/order-resource/{$order->id}";
            $body->shipmentAddress = self::setShipmentAddress($order);

            return $this->moySklad->query()
                ->entity()
                ->customerorder()
                ->create($body);
        } catch (\Exception $e) {
            \Log::error($e->getMessage());
            return $e->getMessage();
        }
    }


    public function getCustomerOrderById(string $href)
    {
        $explodedHref = explode('/', $href);
        $uuid = array_pop($explodedHref);

        return $this->moySklad->query()
            ->entity()
            ->customerorder()
            ->byId($uuid)
            ->expand('state')
            ->get();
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
