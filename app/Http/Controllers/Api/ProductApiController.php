<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use \Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($ids = null, $pick = null): AnonymousResourceCollection
    {

        $query = Product::query();

        if ($ids) {
            $query = $query->whereIn('id', $ids);
        }

        $makeHidden = self::checkPick($query, $pick);

        if (!empty($makeHidden)) {
            return ProductResource::collection($query->get()->makeHidden($makeHidden));
        }

//        if (!$request->categories) {
//            $products = Product::with('images')->get();
//        } else {
//            $products = new Collection();
//
//            foreach ($request->categories as $category_id) {
//                $category = Category::find((int)$category_id);
//
//                if ($category) {
//                    $products->push($category->products()->with('images')->get());
//                }
//            }
//        }

        return ProductResource::collection($query->get());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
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
    public function show(string $id, $pick)
    {
        $query = Product::query()
            ->where('id', $id);

        $makeHidden = self::checkPick($query, $pick);

        if (!empty($makeHidden)) {
            return ProductResource::collection($query->get()->makeHidden($makeHidden));
        }

        return ProductResource::collection($query->get());
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * Make response for Api-request from Front-end
     */
    public function getProducts(Request $request)
    {
        $query = $request->request->get('query');
//        dd($query);
        $pick = $request->request->get('pick');
//        dd($pick);

        if (!$query) { // все товары
            return $this->index($pick);
        } else {
            if (is_array($query['id'])) { // несколько товаров по id
                return $this->index($query['id'], $pick);
            }

            return $this->show($query['id'], $pick); // один товар
        }
    }


    /**
     * Check additional params of Api-request
     */
    private function checkPick($query, $pick): array
    {
        $makeHidden = [];

        if (!isset($pick['images']) or $pick['images'] !== 'false') {
            $query->with('images');
        }

        if ($pick && is_array($pick)) {
            foreach ($pick as $col => $value) {
                if ($value === 'false') {
                    $makeHidden[] = $col;
                }
            }
        }

        return $makeHidden;
    }
}
