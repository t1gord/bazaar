<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Api\CatalogHelper;
use App\Http\Resources\Category\FilterLinksCategoryResource;
use App\Http\Resources\Category\SeoFilterCategoryResource;
use App\Http\Resources\Product\CategoryProductResource;
use App\Http\Resources\Product\ProductCollection;
use App\Models\Category;
use App\Models\Product;
use App\Models\SeoFilterCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SeoFilterCategoryApiController extends ApiController
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, $categoryId = false): JsonResponse|AnonymousResourceCollection
    {
        if (!$categoryId) {
            $query = $request->input('query', false);
            $categoryId = $query['categoryId'] ?? false;

            if (!$query or !$categoryId)
                return response()->json(['data' => 'empty']);
        }

        return FilterLinksCategoryResource::collection(Category::find($categoryId)->seoFilters);

    }


    /**
     * Display the specified resource.
     */
    public function show(Request $request): JsonResponse|array
    {
        $query = $request->input('query');
        $categoryId = $query['categoryId'] ?? null;
        $seoFilter = $query['seoFilter'] ?? false;
        $productsFilter = $query['productsFilter'] ?? false;
        $url = $query['url'] ?? false;

        $additional = $request->input('additional');

        if (!$query) {
            return response()->json([
                'ok' => false,
                'error' => 'query is empty'
            ]);
        }

        // получаем настройки фильтра
        if ($url) {
            $seoFilterCategory = SeoFilterCategory::whereRelation('url', 'url', '=', $url)->first();

            if (!$seoFilterCategory) {
                return response()->json([
                    'ok' => false,
                    'error' => 'seo-filter with such url is not found'
                ]);
            }

        } else {
            $seoFilterCategory = SeoFilterCategory::where('seo_url', $seoFilter)->where('category_id', $categoryId)->first();
        }

        $filter = optional($seoFilterCategory)->filter;
        if ($filter) {
            $categoryId = $categoryId ?? $seoFilterCategory->category_id;
            $productCategoryIds = Category::find($categoryId)->descendants()->pluck('id')->push($categoryId);

            $productsQuery = Product::whereHas('categories', function ($query) use ($productCategoryIds) {
                $query->whereIn('category_id', $productCategoryIds);
            });

            foreach ($filter as $attribute => $value) {
                $productsQuery->whereHas('attributes', function ($query) use ($attribute, $value) {
                    if (is_array($value)) {
                        // Если значение массив, то это диапазон
                        $minValue = $value[0];
                        $maxValue = $value[1];

                        $query->whereHas('attributeValue', function ($q) use ($attribute, $minValue, $maxValue) {
                            $q->where('attribute_id', $attribute)
                                ->where(function ($q) use ($minValue, $maxValue) {
                                    //ищем число в начале строки, преобразовываем в инт
                                    $q->whereRaw('CAST(SUBSTRING(value FROM \'^[0-9]+\') AS INTEGER) BETWEEN ? AND ?', [$minValue, $maxValue]);
                                });
                        });
                    } else {
                        // Если значение не массив
                        $query->where('attribute_id', $attribute)->where('value_id', $value);
                    }
                });
            }
        }


        if (!$filter) {
            $response = ['data' => new SeoFilterCategoryResource($seoFilterCategory)];

        } else {
            if ($productsFilter)
                $productsQuery = CatalogHelper::filter($productsQuery, $productsFilter);

            if (isset($additional['limit'])) {
                $perPage = $additional['limit'];
                $currentPage = $additional['page'] ?? 1;

                $response = [
                    'data' => new SeoFilterCategoryResource($seoFilterCategory),
                    'products' => new ProductCollection($productsQuery->paginate(perPage: $perPage, page: $currentPage))
                ];

            } else {
                $response = [
                    'data' => new SeoFilterCategoryResource($seoFilterCategory),
                    'products' => CategoryProductResource::collection($productsQuery->get())
                ];

            }
        }

        return $response;
    }


    public function getMenuFilters(Request $request): JsonResponse|AnonymousResourceCollection
    {
        $query = $request->input('query', false);
        $filterType = $query['filterType'] ?? false;

        if (!$query or !$filterType)
            return response()->json(['data' => 'empty']);

        return FilterLinksCategoryResource::collection(SeoFilterCategory::where('filter_type', $filterType)->get());
    }
}
