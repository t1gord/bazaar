<?php

namespace App\Http\Controllers;

use App\Jobs\SyncCustomerOrder;
use App\Jobs\SyncOneProduct;
use Illuminate\Http\JsonResponse;

class MoySkladWebhookController extends Controller
{
    /**
     * @return JsonResponse
     */
    public function handle(): JsonResponse
    {
//        $json = '{"meta":{"type":"product","href":"https://api.moysklad.ru/api/remap/1.2/entity/product/ff496717-b821-11e9-9109-f8fc0002fee8"},"action":"UPDATE","accountId":"a993e68e-4127-11e8-9109-f8fc00004ee3"}';
//
//        $event = json_decode($json, true);

        $request = request()->json()->all();

        $event = $request['events'][0] ?? [];


        if (isset($event['meta']['type']) && isset($event['meta']['href'])) {
            switch ($event['meta']['type']) {
                case 'customerorder':
                    SyncCustomerOrder::dispatch($event['meta']['href']);
                    break;
                case 'product':
                    SyncOneProduct::dispatch($event['meta']['href']);
                    break;
            }
        }

        unset($event);

        return response()->json(true);
    }
}
