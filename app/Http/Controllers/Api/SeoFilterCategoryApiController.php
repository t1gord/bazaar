<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Category\CategoryResource;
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
            $categoryId = $query['category_id'] ?? false;

            if (!$query or !$categoryId)
                return response()->json(false);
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
        $category_id = $query['category_id'] ?? null;
        $seo_url = $query['seo_url'] ?? false;

        if (!$query or !$seo_url)
            return response()->json(false);


        // получаем настройки фильтра
        $seoFilterCategory = SeoFilterCategory::where('seo_url', $seo_url)->where('category_id', $category_id);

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

        if ($category_id) {
            if (!$productAttributes) {
                $response = SeoFilterCategoryResource::collection($seoFilterCategory->get());
            } else {
                $categoryQuery = Category::where('id', $category_id);
                $subCategories = $categoryQuery->first()->descendants()->withCount('products')->get();
                $productsQuery = $categoryQuery->first()->products()->whereIn('id', $productAttributes)->with('images');
                foreach ($subCategories as $child) {
                    $childProductsQuery = $child->products()->whereIn('id', $productAttributes)->with('images');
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
        $filterType = $query['filter_type'] ?? false;

        if (!$query or !$filterType)
            return response()->json(false);

        return FilterLinksCategoryResource::collection(SeoFilterCategory::where('filter_type', $filterType)->get());
    }
}
