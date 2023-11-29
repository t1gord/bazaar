<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Constants\ErrorCode;
use App\Helpers\Api\CatalogHelper;
use App\Helpers\Api\CheckPick;
use App\Http\Requests\ProductCartCountRequest;
use App\Http\Requests\ProductRequest;
use App\Http\Requests\ProductsListRequest;
use App\Http\Resources\Product\CategoryProductResource;
use App\Http\Resources\Product\ProductCollection;
use App\Http\Resources\Product\ProductResource;
use App\Http\Resources\Product\ProductUrlsResource;
use App\Http\Resources\Product\ProductUrlsResourceCollection;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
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
        $additional = $request->input('additional', []);

        if (!$productId) {
            $productId = CatalogHelper::getIdByUrl($chainUrl);

            if (!$productId) {
                return $this->sendError('no Product with such chainUrl', ErrorCode::Exists, 404);
            }
        }

        $q = Product::query()
            ->where('id', $productId);

        return $this->sendResponse(ProductResource::collection($this->setResponse($additional, $q, $pick)));
    }


    /**
     * Несколько товаров по списку id
     *
     * @param ProductsListRequest $request
     * @return JsonResponse
     */
    public function getProductsList(ProductsListRequest $request): JsonResponse
    {
        $productsFilter = $request->input('query.productsFilter');
        $orderBy = $request->input('additional.orderBy');

        $q = Product::query()
            ->where('active', true)
            ->whereIn('products_products.id', $request->input('query.listId'))
            ->with([
                'categories',
                'isNew',
                'isHit',
                'favoriteForUsers',
                'color',
                'color.attributeValue',
                'discountPrices',
                'salePrice',
                'images',
                'url'
            ]);

        if ($productsFilter)
            $q = CatalogHelper::filter($q, $productsFilter);

        if ($orderBy)
            $q = CatalogHelper::setOrderBy($q, $orderBy);

        return $this->sendResponse(
            CategoryProductResource::collection(
                $this->setResponse($request->input('additional', []), $q, $request->input('pick'))
            )
        );
    }


    /**
     * @param ProductsListRequest $request
     * @return JsonResponse
     */
    public function getFilters(ProductsListRequest $request): JsonResponse
    {
        return $this->sendResponse(
            CatalogHelper::getCategoryFilters(
                Product::query()->whereIn('id', $request->input('query.listId'))->get(), $request
            )
        );
    }


    /**
     * Получить количество товара в корзине
     *
     * @param ProductCartCountRequest $request
     * @return JsonResponse
     */
    public function cartCount(ProductCartCountRequest $request): JsonResponse
    {

        return response()->json([
            'data' => CatalogHelper::countProductInCart(
                $request->input('query.id'),
                $request->input('query.userId')
            ),
        ]);
    }


    /**
     * Список url товаров (метод для билдера Next.js)
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getProductsUrl(Request $request): JsonResponse
    {
        $limit = $request->input('additional.limit');
        $page = $request->input('additional.page', 1);

        if ($limit) {
            return $this->sendResponse(
                new ProductUrlsResourceCollection(
                    Product::with('categories')
                        ->select(['id', 'seo_url'])
                        ->paginate(perPage: $limit, page: $page)
                )
            );
        }

        return $this->sendResponse(
            ProductUrlsResource::collection(
                Product::with('categories')->select(['id', 'seo_url'])->get()
            )
        );
    }


    /**
     * Устанавливает состав полей в ответе на основе настроек в `pick` и `additional` из запроса
     * @param array $additional
     * @param Builder $q
     * @param array|null $pick
     * @return LengthAwarePaginator|Collection
     */
    public function setResponse(array $additional, Builder $q, array $pick = null): Collection|LengthAwarePaginator
    {
        $invertPick = $additional['invertPick'] ?? false;

        $q = CheckPick::product($q, $pick, $invertPick);

        if (isset($additional['limit'])) {
            if (isset($additional['page'])) {
                $response = $q->paginate(perPage: $additional['limit'], page: $additional['page']);
            } else {
                $response = $q->paginate($additional['limit']);
            }
        } else {
            $response = $q->get();
        }

        return $response;
    }


    /**
     * @return JsonResponse
     */
    public function countAll(): JsonResponse
    {
        return $this->sendResponse(
            Product::where('active', true)->count()
        );
    }
}
