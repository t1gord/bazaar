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
//        Sync::products();
//        return "ok";
//        return "ok";
        Product::truncate();
        SyncProducts::dispatch();
        return "ok";
    }

    public function dispatchSyncCategories()
    {
        Category::truncate();
        SyncCategories::dispatch();
        return "ok";
    }
}
