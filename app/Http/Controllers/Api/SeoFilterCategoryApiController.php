<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Api\CatalogHelper;
use App\Http\Controllers\Controller;
use App\Http\Resources\Category\FilterLinksCategoryResource;
use App\Http\Resources\Category\SeoFilterCategoryResource;
use App\Http\Resources\Product\CategoryProductResource;
use App\Http\Resources\Product\ProductCollection;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\SeoFilterCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SeoFilterCategoryApiController extends Controller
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
    public function show(Request $request): JsonResponse|AnonymousResourceCollection
    {
        $query = $request->input('query');
        $additional = $request->input('additional', false);
        $categoryId = $query['categoryId'] ?? null;
        $seoUrl = $query['seoFilter'] ?? false;
        $productsFilter = $query['productsFilter'] ?? false;


        if (!$query or !$seoUrl)
            return response()->json(['data' => 'empty']);


        // получаем настройки фильтра
        $seoFilterCategory = SeoFilterCategory::where('seo_url', $seoUrl)->where('category_id', $categoryId);

        $filter = ($seoFilterCategory->first()) ? $seoFilterCategory->first()->filter : false;

        // получаем список id товаров с таким набором атрибутов
        $productAttributes = [];
        if ($filter !== false) {
            foreach ($filter as $item => $value) {
                $productIds = ProductAttribute::where('attribute_id', $item)->where('value_id', $value)->pluck('product_id');
                $productAttributes = \Arr::prepend($productAttributes, $productIds);
            }

            $productAttributes = array_unique(\Arr::collapse($productAttributes));
        }

        // получаем товары этой категории (и дочерних) по списку id
        if ($categoryId) {
            if (!$productAttributes) {
                $response = SeoFilterCategoryResource::collection($seoFilterCategory->get());
            } else {
                $categoryQuery = Category::where('id', $categoryId);
                $subCategories = $categoryQuery->first()->descendants()->withCount('products')->get();
                $productsQuery = $categoryQuery->first()->products()->whereIn('id', $productAttributes)->with('images');

                if ($productsFilter)
                    $productsQuery = CatalogHelper::filter($productsQuery, $productsFilter);

                foreach ($subCategories as $child) {
                    $childProductsQuery = $child->products()->whereIn('id', $productAttributes)->with('images');

                    if ($productsFilter)
                        $childProductsQuery = CatalogHelper::filter($childProductsQuery, $productsFilter);

                    $productsQuery = $childProductsQuery->union($productsQuery);
                }

                if (isset($additional['limit'])) {
                    $perPage = $additional['limit'];
                    $currentPage = $additional['page'] ?? 1;

                    $response = SeoFilterCategoryResource::collection($seoFilterCategory->get())
                        ->additional([
                            'products' => new ProductCollection($productsQuery->paginate(perPage: $perPage, page: $currentPage)),
                        ]);

                } else {
                    $response = SeoFilterCategoryResource::collection($seoFilterCategory->get())
                        ->additional([
                            'products' => CategoryProductResource::collection($productsQuery->get()),
                        ]);
                }
            }


        } else {
            if (isset($additional['limit'])) {
                $perPage = $additional['limit'];
                $currentPage = $additional['page'] ?? 1;

                $response = SeoFilterCategoryResource::collection($seoFilterCategory->get())
                    ->additional([
                        'products' => new ProductCollection(Product::whereIn('id', $productAttributes)
                            ->paginate(perPage: $perPage, page: $currentPage)),
                    ]);

            } else {
                $response = SeoFilterCategoryResource::collection($seoFilterCategory->get())
                    ->additional([
                        'products' => CategoryProductResource::collection(Product::whereIn('id', $productAttributes)
                            ->get()),
                    ]);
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
