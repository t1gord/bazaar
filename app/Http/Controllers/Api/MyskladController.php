<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Moysklad\Sync;
use App\Http\Controllers\Controller;
use App\Jobs\SyncCategories;
use App\Jobs\SyncProducts;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Exception;

class MyskladController extends ApiController
{

    public function dispatchSyncProducts(Request $request)
    {
        SyncProducts::dispatch();
        return "ok";
    }

    public function dispatchSyncCategories()
    {
        SyncCategories::dispatch();
        return "ok";
    }

    public function getCategories()
    {
        $categories = Sync::categories();

        return $categories;
        return response()->json(true);
    }

    public function getProducts()
    {
        //        ini_set('max_execution_time', 6000);
//
//        try {
//            for ($i = 1; $i < 36; $i++) {
//                $offset = ($i-1) * 100;
//                Sync::products($offset, 100);
//                file_put_contents($_SERVER['DOCUMENT_ROOT'] . '/mmyskladsynchlog.txt', $i . "\n", FILE_APPEND);
//                sleep(1);
//            }
//        } catch (Exception $e) {
//            Log::error($e->getTraceAsString());
//            return $e->getTraceAsString();
//        }

        $products = Sync::products(200, 10);
//        $products = Sync::products(100, 10);

        return response()->json(true);
//        return response()->json($products);
    }
}
