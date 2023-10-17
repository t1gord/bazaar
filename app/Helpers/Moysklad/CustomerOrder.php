<?php

namespace App\Helpers\Moysklad;

use Evgeek\Moysklad\Formatters\StdClassFormat;
use Evgeek\Moysklad\Http\GuzzleSenderFactory;
use Evgeek\Moysklad\MoySklad;
use Illuminate\Database\Eloquent\Model;
use stdClass;

class CustomerOrder
{
    public static function create($organization, $counterparty, Model $order)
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
            $body->description = "Ссылка на заказа в админ-панели сайта: https://bazaar-tech.aaccent.su/panel/resource/order-resource/{$order->id}";

            return $ms->query()
                ->entity()
                ->customerorder()
                ->create($body);
        } catch (\Exception $e) {
            \Log::error($e->getMessage());
            return $e->getMessage();
        }
    }
}
