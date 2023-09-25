<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Api\CatalogHelper;
use App\Helpers\Api\CheckPick;
use App\Http\Resources\Category\CategoryCategoryResource;
use App\Http\Resources\Category\CategoryResource;
use App\Http\Resources\Category\FilterLinksCategoryResource;
use App\Http\Resources\Category\SubCategoryCategoryCollection;
use App\Http\Resources\Category\SubCategoryCategoryResource;
use App\Http\Resources\Product\CategoryProductResource;
use App\Http\Resources\Product\ProductCollection;
use App\Models\Category;
use App\Models\MenuSeoFilterCategory;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Collection;

class CategoryApiController extends ApiController
{
    /**
     * Display a listing of the resource.
     */
    public function index($pick = false, $additional = false)
    {
        $query = Category::whereNull('parent_id')->where('active', '=', true);

        $invertPick = $additional['invertPick'] ?? false;

        $query = CheckPick::category($query, $pick, $invertPick);


        // Добавляем к пунктам меню 1 уровня ссылки на Seo фильтры: Новинки, Хиты, Распродажа
        $menu = $additional['menu'] ?? false;

        if ($menu) {
            $menuFilters = new Collection;

            foreach (MenuSeoFilterCategory::all() as $item) {
                $menuFilters = $menuFilters->push(
                    $item->seoFilter->fill([
                        'menu_icon' => $item->menu_icon
                    ])
                );
            }

            return CategoryCategoryResource::collection($query->get())
                ->additional([
                    'menuFilters' => FilterLinksCategoryResource::collection($menuFilters)
                ]);
        }


        return CategoryResource::collection($query->get());
    }


    /**
     * Display the specified resource.
     */
    public function show($id, $pick = false, $additional = false): AnonymousResourceCollection
    {
        $query = Category::where('id', $id)->where('active', true);

        $invertPick = $additional['invertPick'] ?? false;

        $properties = CheckPick::category($query, $pick, $invertPick);

        if (!empty($properties)) {
            return CategoryResource::collection($query->get()->makeHidden($properties));
        }

        return CategoryResource::collection($query->get());
    }


    /**
     * Дочерние категории (первые потомки)
     */
    public function getSubCategories(Request $request)
    {
        $query = $request->input('query', false);
        $additional = $request->input('additional', false);
        $parentId = $query['id'] ?? false;
        $chainUrl = $query['chainUrl'] ?? false;

        if (!$parentId) {
            if (!$chainUrl) {
                return response()->json([
                    'ok' => false,
                    'error' => 'id or/and chainUrl is empty'
                ]);
            }

            $parentId = CatalogHelper::getIdByUrl($chainUrl);
        }


        $parent = Category::where('id', $parentId)
            ->where('active', true)
            ->with('descendants')
            ->withCount('productsWithColor')
            ->first();

        if (!$parent) {
            return response()->json([
                'data' => []
            ]);
        }

        if (isset($additional['limit'])) {
            $perPage = $additional['limit'];
            $currentPage = $additional['page'] ?? 1;

            return new SubCategoryCategoryCollection(
                $parent
                    ->children()
                    ->where('active', true)
                    ->withCount(['products', 'productsWithColor'])
                    ->paginate(perPage: $perPage, page: $currentPage)
            );
        }

        return SubCategoryCategoryResource::collection(
            $parent
                ->children()
                ->where('active', true)
                ->withCount(['products', 'productsWithColor'])
                ->get()
        );
    }


    public function getCategories(Request $request)
    {
        $query = $request->input('query');
        $categoryId = $query['id'] ?? false;
        $chainUrl = $query['chainUrl'] ?? false;
        $productsFilter = $query['productsFilter'] ?? false;
        $orderBy = $additional['orderBy'] ?? false;

        $pick = $request->input('pick');

        $additional = $request->input('additional');
        $invertPick = $additional['invertPick'] ?? false;

        $additionalToResource = [];

        // все категории
        if (!$query) {
            $response = $this->index(pick: $pick, additional: $additional);

        } else {
            if (!$categoryId) {
                if (!$chainUrl) {
                    return response()->json([
                        'ok' => false,
                        'error' => 'id / chainUrl is empty'
                    ]);
                }

                $categoryId = CatalogHelper::getIdByUrl($chainUrl);

                if (!$categoryId) {
                    return response()->json([
                        'ok' => false,
                        'error' => 'category with such chainUrl is not found'
                    ]);
                }
            }

            // Начало построения запроса получения этой категории
            $categoryQuery = Category::where('id', $categoryId)->where('active', true);

            // настраиваем "отложенную" загрузку связанных отношений
            $categoryQuery = CheckPick::category($categoryQuery, $pick, $invertPick);

            $category = $categoryQuery->get();

            $response = CategoryResource::collection($category);


            if (CheckPick::resource($pick, 'products', $invertPick)) {
                $productsQuery = CatalogHelper::getCategoryProductsQuery($category->first(), $additional);

                if ($productsFilter)
                    $productsQuery = CatalogHelper::filter($productsQuery, $productsFilter);


                // TODO: check and setting sorting for new request
                if (isset($additional['orderBy'])) {
                    $productsQuery = CatalogHelper::setOrderBy($productsQuery, $orderBy);
                }


                if (isset($additional['limit'])) {
                    $perPage = $additional['limit'];
                    $currentPage = $additional['page'] ?? 1;

                    $products = new ProductCollection($productsQuery->paginate(perPage: $perPage, page: $currentPage));
                } else {
                    $products = CategoryProductResource::collection($productsQuery->get());
                }

                $additionalToResource['products'] = $products;
            }


            if (CheckPick::resource($pick, 'filter', $invertPick)) {
                $productsQuery = CatalogHelper::getCategoryProductsQuery($category->first(), $additional);

                $productsIds = $productsQuery
                    ->with(['activeAttributes', 'activeAttributes.attributeValue', 'activeAttributes.attribute'])
                    ->select(['id', 'mysklad_uuid', 'base_price'])
                    ->get();

                $additionalToResource['filter'] = CatalogHelper::getCategoryFilters($productsIds, $request);
            }
        }

        if ($additionalToResource)
            $response->additional($additionalToResource);

        return $response;
    }

}
