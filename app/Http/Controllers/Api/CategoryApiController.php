<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Api\CatalogHelper;
use App\Helpers\Api\CheckPick;
use App\Http\Requests\CategoryRequest;
use App\Http\Resources\Category\CategoryCategoryResource;
use App\Http\Resources\Category\CategoryResource;
use App\Http\Resources\Category\FilterLinksCategoryResource;
use App\Http\Resources\Category\SubCategoryCategoryCollection;
use App\Http\Resources\Category\SubCategoryCategoryResource;
use App\Http\Resources\Product\CategoryProductResource;
use App\Http\Resources\Product\ProductCollection;
use App\Models\Category;
use App\Models\MenuSeoFilterCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Collection;

class CategoryApiController extends ApiController
{
    /**
     * Display a listing of the resource.
     */
    public function index(CategoryRequest $request): AnonymousResourceCollection
    {
        $pick = $request->input('pick');
        $additional = $request->input('additional');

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
     *
     * @param CategoryRequest $request
     * @return JsonResponse
     */
    public function getSubCategories(CategoryRequest $request): JsonResponse
    {
        $parentId = $request->input('query.id') ?? CatalogHelper::getIdByUrl($request->input('query.chainUrl'));

        $parent = Category::where('id', $parentId)
            ->where('active', true)
            ->with('descendants')
            ->withCount('productsWithColor')
            ->first();

        $subcategories = $parent->children()
            ->where('active', true)
            ->withCount(['products', 'productsWithColor']);

        $perPage = $request->input('additional.limit');
        $currentPage = $request->input('additional.page', 1);

        if ($perPage) {
            $return = $subcategories->paginate(perPage: $perPage, page: $currentPage);
        } else {
            $return = $subcategories->get();
        }

        return $this->sendResponse(
            SubCategoryCategoryResource::collection($return),
            200
        );
    }


    public function getCategories(CategoryRequest $request)
    {
        $categoryId = $request->input('query.id') ?? CatalogHelper::getIdByUrl($request->input('query.chainUrl'));
        $productsFilter = $request->input('query.productsFilter');

        $orderBy = $request->input('additional.orderBy');
        $invertPick = $request->input('additional.invertPick');

        $pick = $request->input('pick');

        $additionalToResource = ['ok' => true];

        // Начало построения запроса получения этой категории
        $categoryQuery = Category::where('id', $categoryId)->where('active', true);

        // настраиваем "отложенную" загрузку связанных отношений
        $categoryQuery = CheckPick::category($categoryQuery, $pick, $invertPick);

        $category = $categoryQuery->get();

        $response = CategoryResource::collection($category);


        if (CheckPick::resource($pick, 'products', $invertPick)) {
            $productsQuery = CatalogHelper::getCategoryProductsQuery($category->first(), $request->input('additional'));

            if ($productsFilter)
                $productsQuery = CatalogHelper::filter($productsQuery, $productsFilter);


            if ($orderBy) {
                $productsQuery = CatalogHelper::setOrderBy($productsQuery, $orderBy);
            }


            $perPage = $request->input('additional.limit');

            if ($perPage) {
                $currentPage = $request->input('additional.page', 1);

                $products = new ProductCollection($productsQuery->paginate(perPage: $perPage, page: $currentPage));
            } else {
                $products = CategoryProductResource::collection($productsQuery->get());
            }

            $additionalToResource['products'] = $products;
        }


        if (CheckPick::resource($pick, 'filter', $invertPick)) {
            $productsQuery = CatalogHelper::getCategoryProductsQuery($category->first(), $request->input('additional'));

            $productsIds = $productsQuery
                ->with(['activeAttributes', 'activeAttributes.attributeValue', 'activeAttributes.attribute'])
                ->select(['id', 'mysklad_uuid', 'base_price'])
                ->get();

            $additionalToResource['filter'] = CatalogHelper::getCategoryFilters($productsIds, $request);
        }


        if ($additionalToResource)
            $response->additional($additionalToResource);

        return $response;
    }

}
