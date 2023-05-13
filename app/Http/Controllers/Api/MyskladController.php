<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Moysklad\Sync;
use App\Http\Controllers\Controller;
use App\Jobs\SyncCategories;
use App\Jobs\SyncProducts;
use App\Models\CategoriesCategory;
use App\Models\Category;
use App\Models\ProductsProduct;
use Evgeek\Moysklad\MoySklad;
use Illuminate\Http\Request;
use MongoDB\Driver\Exception\ExecutionTimeoutException;
use mysql_xdevapi\Exception;

class MyskladController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
//        $categories = Category::with('children')->where('parent_id', null)->get();
//        return CategoryResource::collection($categories);
    }

    /**
     * Показать дочерние категории
     */
    public function children($id)
    {
//        $children = Category::with('children')->where('parent_id', $id)->get();
//        return CategoryResource::collection($children);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        //
    }

    public function dispatchSyncProducts(Request $request)
    {
//        Sync::products();
//        return "ok";
//        return "ok";
        ProductsProduct::truncate();
        SyncProducts::dispatch();
        return "ok";
    }

    public function dispatchSyncCategories()
    {
        CategoriesCategory::truncate();
        SyncCategories::dispatch();
        return "ok";
    }
}
