<?php

namespace App\Services\MoySklad;

use Evgeek\Moysklad\Formatters\StdClassFormat;
use Evgeek\Moysklad\Http\GuzzleSenderFactory;
use Evgeek\Moysklad\MoySklad;

class MoySkladService
{
    /**
     * @var MoySklad
     */
    public MoySklad $moySklad;

    
    public function __construct()
    {
        $this->moySklad = new MoySklad(
            credentials: [config('services.mysklad.login'), config('services.mysklad.password')],
            formatter: new StdClassFormat(),
            requestSenderFactory: new GuzzleSenderFactory(retries: 3, exceptionTruncateAt: 4000)
        );
    }

}
