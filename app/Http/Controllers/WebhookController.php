<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->all();

        dd($payload);

        \Log::info(Carbon::now() . '::: MoySklad webhook data:', $payload);

        return response()->json('ok');
    }
}
