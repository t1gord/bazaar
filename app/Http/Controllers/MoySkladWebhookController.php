<?php

namespace App\Http\Controllers;

use App\Jobs\SyncOneProduct;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MoySkladWebhookController extends Controller
{
    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function handle(Request $request)
    {
//        $payload = $request->all();

        $event = $request->input('events')[0];

        if ($event->meta->type === 'product') {
            $href = explode('/', $event->meta->href);
            $productId = array_pop($href);

            SyncOneProduct::dispatch($productId);
        }

        //        \Log::info(Carbon::now() . '::: MoySklad webhook data:', $payload);

        return response()->json(true);
    }
}
