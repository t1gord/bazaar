<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Api\CatalogHelper;
use App\Http\Resources\Category\FilterLinksCategoryResource;
use App\Http\Resources\Product\SearchProductResource;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SearchApiController extends ApiController
{
    public function search(Request $request): JsonResponse|AnonymousResourceCollection
    {
        $query = $request->input('query');
        $additional = $request->input('additional');
        $productsFilter = $request->input('query.productsFilter');
        $orderBy = $request->input('additional.orderBy');

        if (!$query or !isset($query['q'])) {
            return response()->json(false);
        }

        $productQueryBuilder = Product::search($query['q']);

        $categoryQueryBuilder = Category::search($query['q']);

        // если нужно точное вхождение
        if (isset($query['exactMatch']))
            $productQueryBuilder = $productQueryBuilder->where($query['exactMatch'], $query['q']);

        // если есть фильтр
        if ($productsFilter)
            $productQueryBuilder = CatalogHelper::filter($productQueryBuilder, $productsFilter);

        if ($orderBy)
            $productQueryBuilder = CatalogHelper::setOrderBy($productQueryBuilder, $orderBy);

        // если есть пагинация
        if (isset($additional['limit'])) {
            if (isset($additional['page'])) {
                return SearchProductResource::collection(
                    $productQueryBuilder->paginate((int)$additional['limit'], 'page', (int)$additional['page'])
                )->additional([
                    'category' => FilterLinksCategoryResource::collection($categoryQueryBuilder->get()),
                ]);
            }

            return SearchProductResource::collection($productQueryBuilder->paginate((int)$additional['limit']))
                ->additional([
                    'category' => FilterLinksCategoryResource::collection($categoryQueryBuilder->get()),
                ]);
        }

        return SearchProductResource::collection($productQueryBuilder->get())
            ->additional([
                'category' => FilterLinksCategoryResource::collection($categoryQueryBuilder->get()),
            ]);

    }
}
