<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Api\CatalogHelper;
use App\Helpers\Api\CheckPick;
use App\Http\Requests\ProductRequest;
use App\Http\Requests\ProductsListRequest;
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
     * Получить один товар
     *
     * @param ProductRequest $request
     * @return JsonResponse
     */
    public function getProduct(ProductRequest $request): JsonResponse
    {
        $productId = $request->input('query.id');
        $chainUrl = $request->input('query.chainUrl');

        $pick = $request->input('pick');
        $additional = $request->input('additional');

        if (!$productId) {
            $productId = CatalogHelper::getIdByUrl($chainUrl);

            if (!$productId) {
                return $this->sendError('no Product with such chainUrl');
            }
        }

        $q = Product::query()
            ->where('id', $productId);

        return $this->sendResponse($this->setResponse($additional, $q, $pick));
    }


    /**
     * Несколько товаров по списку id
     *
     * @param ProductsListRequest $request
     * @return JsonResponse
     */
    public function getProductsList(ProductsListRequest $request): JsonResponse
    {
        $q = Product::query()->with('url')->whereIn('id', $request->input('query.listId'));

        return $this->sendResponse(
            $this->setResponse($request->input('additional'), $q, $request->input('pick'))
        );
    }


    /**
     * Получить количество товара в корзине
     *
     * @param Request $request
     * @return JsonResponse
     */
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
     * Список url товаров (метод для билдера Next.js)
     *
     * @param Request $request
     * @return ProductUrlsResourceCollection|AnonymousResourceCollection
     */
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
