<?php

namespace App\Helpers\Moysklad;

use Evgeek\Moysklad\Formatters\StdClassFormat;
use Evgeek\Moysklad\Http\GuzzleSenderFactory;
use Evgeek\Moysklad\MoySklad;
use stdClass;

/**
 * Вспомогательный класс для работы с компаниями в МойСклад
 */
class Organization
{
    /**
     * Получить объект компании для которой создавать заказы
     * @return false|stdClass
     */
    public static function get(): false|stdClass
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
