<?php

namespace App\Helpers\Moysklad;

use Evgeek\Moysklad\Formatters\StdClassFormat;
use Evgeek\Moysklad\Http\GuzzleSenderFactory;
use Evgeek\Moysklad\MoySklad;

class Counterparty
{
    public static function get(string $counterpartyId)
    {
        $ms = new MoySklad(
            credentials: [config('services.mysklad.login'), config('services.mysklad.password')],
            formatter: new StdClassFormat(),
            requestSenderFactory: new GuzzleSenderFactory(retries: 3, exceptionTruncateAt: 4000)
        );

        try {
            return $ms->query()
                ->entity()
                ->method('counterparty')
                ->byId($counterpartyId)
                ->get();
        } catch (\Exception $e) {
            \Log::error($e->getMessage());
            return false;
        }
    }


    public static function create(string $name, string $email = '', string $phone = '', array $tags = [])
    {
        $ms = new MoySklad(
            credentials: [config('services.mysklad.login'), config('services.mysklad.password')],
            formatter: new StdClassFormat(),
            requestSenderFactory: new GuzzleSenderFactory(retries: 3, exceptionTruncateAt: 4000)
        );

        try {
            return $ms->query()
                ->entity()
                ->method('counterparty')
                ->send('POST', [
                    'name' => $name,
                    'email' => $email,
                    'phone' => $phone,
                    'tags' => $tags
                ]);
        } catch (\Exception $e) {
            \Log::error($e->getMessage());
            return false;
        }
    }
}
