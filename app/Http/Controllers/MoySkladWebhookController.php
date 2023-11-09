<?php

namespace App\Http\Controllers;

use App\Jobs\SyncCustomerOrder;
use App\Jobs\SyncOneProduct;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MoySkladWebhookController extends Controller
{
    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function handle(Request $request): JsonResponse
    {
//        $json = '{"meta":{"type":"customerorder","href":"https:\/\/api.moysklad.ru\/api\/remap\/1.2\/entity\/customerorder\/45dd2bc9-6cbd-11ee-0a80-097f00172141"},"action":"UPDATE","accountId":"a993e68e-4127-11e8-9109-f8fc00004ee3"}';
//        $event = json_decode($json);

        $data = request()->json()->all();

        $event = $data['events'][0] ?? [];


        if (isset($event['meta']['type']) && isset($event['meta']['href'])) {
            \Log::debug('Webhook: Type:' . $event['meta']['type'] . ', Action: ' . ($event['action'] ?? '') . ', Href:' . $event['meta']['href']);
            switch ($event['meta']['type']) {
                case 'customerorder':
                    SyncCustomerOrder::dispatch($event['meta']['href']);
                    break;
                case 'product':
                    SyncOneProduct::dispatch($event->meta->href);
                    break;
            }
        }

        unset($event);

        return response()->json(true);
    }
}
