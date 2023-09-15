<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Api\CatalogHelper;
use App\Helpers\Api\CheckPick;
use App\Http\Controllers\Controller;
use App\Http\Resources\Product\ProductCollection;
use App\Http\Resources\Product\ProductResource;
use App\Http\Resources\Product\ProductUrlsResource;
use App\Http\Resources\Product\ProductUrlsResourceCollection;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductApiController extends ApiController
{
    /**
     * Display a listing of the resource.
     */
    public function index($ids = false, $pick = false, $additional = false): AnonymousResourceCollection|ProductCollection
    {
        $q = Product::query()->with('url');

        if ($ids) {
            $q = $q->whereIn('id', $ids);
        }

        return $this->setResponse($additional, $q, $pick, true);

    }


    public function getProductsUrl(Request $request): ProductUrlsResourceCollection|AnonymousResourceCollection
    {
        $additional = $request->input('additional', false);
        $limit = $additional['limit'] ?? false;
        $page = $additional['page'] ?? 1;

        if ($limit) {
            return new ProductUrlsResourceCollection(
                Product::with('categories')
                    ->select(['id', 'seo_url'])
                    ->paginate(perPage: $limit, page: $page)
            );
        }

        return ProductUrlsResource::collection(
            Product::with('categories')->select(['id', 'seo_url'])->get()
        );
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
     * Make response for Api-request from Front-end
     */
    public function getProducts(Request $request): JsonResponse|AnonymousResourceCollection|ProductCollection
    {
        $query = $request->input('query', false);
        $pick = $request->input('pick', false);
        $additional = $request->input('additional', false);

        if (!$query) { // все товары
            return $this->index(pick: $pick, additional: $additional);
        } else {
            $productId = $query['id'] ?? false;
            $chainUrl = $query['chainUrl'] ?? false;

            if (!$productId) {
                if(!$chainUrl) {
                    return response()->json([
                        'ok' => false,
                        'error' => 'id / chainUrl is empty'
                    ]);
                }

                $productId = CatalogHelper::getIdByUrl($chainUrl);

                if (!$productId) {
                    return response()->json([
                        'ok' => false,
                        'error' => 'no Product with such chainUrl'
                    ]);
                }
            }

            if (is_array($productId)) { // несколько товаров по id
                return $this->index($productId, $pick, $additional);
            }

            return $this->show($productId, $pick, $additional); // один товар
        }
    }


    public function cartCount(Request $request): JsonResponse
    {
        $query = $request->input('query', false);

        if (!$query) {
            return response()->json([
                'ok' => false,
                'error' => 'query is empty'
            ]);
        }

        $userId = $query['userId'] ?? false;
        $productId = $query['id'] ?? false;

        if (!$userId or !$productId) {
            return response()->json([
                'ok' => false,
                'error' => 'userId or/and id is empty'
            ]);
        }

        return response()->json([
            'data' => CatalogHelper::countProductInCart($productId, $userId)
        ]);

    }


    /**
     * @param mixed $additional
     * @param Builder $q
     * @param mixed $pick
     * @return ProductCollection|AnonymousResourceCollection
     */
    public function setResponse(mixed $additional, Builder $q, mixed $pick, $list = false): ProductCollection|AnonymousResourceCollection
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
