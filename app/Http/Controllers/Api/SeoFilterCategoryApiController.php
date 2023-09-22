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
            $filterAttributes = array_keys($filter);
            $filterValues = array_values($filter);
            $productCategoryIds = Category::find($categoryId)->descendants()->pluck('id')->push($categoryId);

            $isRangeFilter = false;

            foreach ($filterValues as $value) {
                if (is_array($value)) {
                    $isRangeFilter = true;
                    break;
                }
            }

            $productsQuery = Product::whereHas('attributes', function ($query) use ($filterAttributes, $filterValues, $isRangeFilter) {
                $query->join('attribute_values', 'product_attributes.value_id', '=', 'attribute_values.id');

                if ($isRangeFilter) {
                    foreach ($filterAttributes as $index => $attribute) {
                        if (is_array($filterValues[$index])) {
                            $query->where('attribute_id', $attribute)
                                ->whereBetween('attribute_values.value', $filterValues[$index]);
                        } else {
                            $query->orWhere(function ($q) use ($attribute, $filterValues, $index) {
                                $q->where('attribute_id', $attribute)
                                    ->where('attribute_values.value', $filterValues[$index]);
                            });
                        }
                    }
                } else {
                    $query->whereIn('attribute_id', $filterAttributes)
                        ->whereIn('attribute_values.value', $filterValues);
                }
            })
                ->whereHas('categories', function ($query) use ($productCategoryIds) {
                    $query->whereIn('category_id', $productCategoryIds);
            });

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
