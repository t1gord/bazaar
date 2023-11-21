<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CdekWebhookController extends Controller
{
    public function handle()
    {
        $request = request()->json()->all();

        dd($request);
    }
}
