<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Moysklad\Sync;
use App\Http\Controllers\Controller;
use App\Jobs\SyncCategories;
use App\Jobs\SyncProducts;
use App\Models\Category;
use App\Models\Product;
use Evgeek\Moysklad\MoySklad;
use Illuminate\Http\Request;
use MongoDB\Driver\Exception\ExecutionTimeoutException;
use mysql_xdevapi\Exception;

class MyskladController extends Controller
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
//        $categories = Sync::products(3000, 500);
        $categories = Sync::products(100, 10);

//        return response()->json(true);
        return response()->json($categories);

    }
}
