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
//        $json = '{"meta":{"type":"product","href":"https://api.moysklad.ru/api/remap/1.2/entity/product/01ba6573-0e0c-11eb-0a80-02520009a972"},"action":"UPDATE","accountId":"a993e68e-4127-11e8-9109-f8fc00004ee3"}';
//
//        $event = json_decode($json, true);

        $request = request()->json()->all();

        $event = $request['events'][0] ?? [];


        if (isset($event['meta']['type']) && isset($event['meta']['href'])) {
//            \Log::debug('Webhook: Type:' . $event['meta']['type'] . ', Action: ' . ($event['action'] ?? '') . ', Href:' . $event['meta']['href']);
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
