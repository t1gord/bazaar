<?php

namespace App\Helpers\Moysklad;

use Evgeek\Moysklad\Formatters\StdClassFormat;
use Evgeek\Moysklad\Http\GuzzleSenderFactory;
use Evgeek\Moysklad\MoySklad;

class Organization
{
    public static function get()
    {
        $ms = new MoySklad(
            credentials: [config('services.mysklad.login'), config('services.mysklad.password')],
            formatter: new StdClassFormat(),
            requestSenderFactory: new GuzzleSenderFactory(retries: 3, exceptionTruncateAt: 4000)
        );

        try {
            return $ms->query()
                ->entity()
                ->method('organization')
                ->byId(config('services.mysklad.organization'))
                ->get();
        } catch (\Exception $e) {
            \Log::error($e->getMessage());
            return false;
        }
    }
}
