<?php

namespace App\Helpers\Moysklad;

use App\Helpers\Constants\MoyskladCustomerType;
use Evgeek\Moysklad\Formatters\StdClassFormat;
use Evgeek\Moysklad\Http\GuzzleSenderFactory;
use Evgeek\Moysklad\MoySklad;
use stdClass;

/**
 * Вспомогательный класс для работы с контрагентами в МойСклад
 */
class Counterparty
{
    /**
     * Метод для получения контрагента в МойСклад по его id
     * @param string $counterpartyId
     * @return false|stdClass
     */
    public static function get(string $counterpartyId): false|stdClass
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

    
    /**
     * Метод для создания контрагента в МойСклад
     * @param string $name
     * @param string $email
     * @param string $phone
     * @param string $type
     * @param string $inn
     * @return false|stdClass
     */
    public static function create(
        string $name,
        string $email = '',
        string $phone = '',
        string $type = MoyskladCustomerType::INDIVIDUAL,
        string $inn = ''
    ): false|stdClass
    {
        $ms = new MoySklad(
            credentials: [config('services.mysklad.login'), config('services.mysklad.password')],
            formatter: new StdClassFormat(),
            requestSenderFactory: new GuzzleSenderFactory(retries: 3, exceptionTruncateAt: 4000)
        );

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
            return $ms->query()
                ->entity()
                ->method('counterparty')
                ->send('POST', $data);
        } catch (\Exception $e) {
            \Log::error($e->getMessage());
            return false;
        }
    }
}
