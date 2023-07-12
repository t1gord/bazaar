<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use App\Helpers\Api\CheckPick;

class ProductApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($ids = false, $pick = false, $additional = false): AnonymousResourceCollection
    {

        $query = Product::query();

        $invertPick = $additional['invertPick'] ?? false;

        if ($ids) {
            $query = $query->whereIn('id', $ids);
        }

        $properties = CheckPick::product($query, $pick, $invertPick);

        if (!empty($properties)) {
            return ProductResource::collection($query->get()->makeHidden($properties));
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
    public function show($id, $pick = false, $additional = false): AnonymousResourceCollection
    {
        $query = Product::query()
            ->where('id', $id);

        $invertPick = $additional['invertPick'] ?? false;

        $properties = CheckPick::product($query, $pick, $invertPick);

        if (!empty($properties)) {
            return ProductResource::collection($query->get()->makeHidden($properties));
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
    public function getProducts(Request $request): AnonymousResourceCollection
    {
        $query = $request->input('query', false);
        $pick = $request->input('pick', false);
        $additional = $request->input('additional', false);

        if (!$query) { // все товары
            return $this->index(pick: $pick, additional: $additional);
        } else {
            if (is_array($query['id'])) { // несколько товаров по id
                return $this->index($query['id'], $pick, $additional);
            }

            return $this->show($query['id'], $pick, $additional); // один товар
        }
    }


    public function search(Request $request): false|AnonymousResourceCollection
    {
        $query = $request->input('query');

        if (!$query or !isset($query['q'])) {
            return false;
        }

        $queryBuilder = Product::search($query['q']);

        if (isset($query['exact_match']))
            $queryBuilder = $queryBuilder->where($query['exact_match'], $query['q']);

        if (isset($query['paginate'])) {
            if (isset($query['page'])) {
                return ProductResource::collection(
                    $queryBuilder->paginate((int)$query['paginate'], 'page', (int)$query['page'])
                );
            }

            return ProductResource::collection($queryBuilder->paginate((int)$query['paginate']));
        }

        return ProductResource::collection($queryBuilder->get());

    }
}
