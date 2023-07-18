<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Api\CheckPick;
use App\Http\Controllers\Controller;
use App\Http\Resources\Product\ProductCollection;
use App\Http\Resources\Product\ProductResource;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($ids = false, $pick = false, $additional = false): AnonymousResourceCollection|ProductCollection
    {
        $q = Product::query();

        if ($ids) {
            $q = $q->whereIn('id', $ids);
        }

        return $this->setResponse($additional, $q, $pick);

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
    public function show($id, $pick = false, $additional = false): AnonymousResourceCollection|ProductCollection
    {
        $q = Product::query()
            ->where('id', $id);

        return $this->setResponse($additional, $q, $pick);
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
    public function getProducts(Request $request): AnonymousResourceCollection|ProductCollection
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


    public function search(Request $request): JsonResponse|AnonymousResourceCollection
    {
        $query = $request->input('query');
        $additional = $request->input('additional', false);

        if (!$query or !isset($query['q'])) {
            return response()->json(false);
        }

        $queryBuilder = Product::search($query['q']);

        if (isset($query['exact_match']))
            $queryBuilder = $queryBuilder->where($query['exact_match'], $query['q']);

        if (isset($additional['limit'])) {
            if (isset($additional['page'])) {
                return ProductResource::collection(
                    $queryBuilder->paginate((int)$additional['limit'], 'page', (int)$additional['page'])
                );
            }

            return ProductResource::collection($queryBuilder->paginate((int)$additional['limit']));
        }

        return ProductResource::collection($queryBuilder->get());

    }

    /**
     * @param mixed $additional
     * @param Builder $q
     * @param mixed $pick
     * @return ProductCollection|AnonymousResourceCollection
     */
    public function setResponse(mixed $additional, Builder $q, mixed $pick): ProductCollection|AnonymousResourceCollection
    {
        $invertPick = $additional['invertPick'] ?? false;

        $q = CheckPick::product($q, $pick, $invertPick);

        if (isset($additional['limit'])) {
            if (isset($additional['page'])) {
                $response = $q->paginate(perPage: $additional['limit'], page: $additional['page']);
            } else {
                $response = $q->paginate($additional['limit']);
            }

            return new ProductCollection($response);
        } else {
            $response = $q->get();

            return ProductResource::collection($response);
        }
    }
}
