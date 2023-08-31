<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Api\CatalogHelper;
use App\Helpers\Api\CheckPick;
use App\Http\Controllers\Controller;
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

class CategoryApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($pick = false, $additional = false): AnonymousResourceCollection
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

            return CategoryCategoryResource::collection($query->get())->additional([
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
        $query = Category::where('id', $id);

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

        if(!$parentId and !$chainUrl) {
            return response()->json([
                'ok' => false,
                'error' => 'id or/and chainUrl is empty'
            ]);
        }

        if (!$parentId and $chainUrl) {
            $parentId = CatalogHelper::getIdByUrl($chainUrl);
        }

        $parent = Category::where('id', $parentId)->with('descendants')->withCount('productsWithColor')->first();

        if (!$parent) {
            return response()->json([
                'data' => []
            ]);
        }

        if (isset($additional['limit'])) {
            $perPage = $additional['limit'];
            $currentPage = $additional['page'] ?? 1;

            return new SubCategoryCategoryCollection(
                $parent->descendants()->withCount(['products', 'productsWithColor'])->paginate(perPage: $perPage, page: $currentPage)
            );
        }

//        return $parent->children()->withCount(['products', 'productsWithColor'])->get();
        return SubCategoryCategoryResource::collection($parent->descendants()->withCount(['products', 'productsWithColor'])->get());
    }


    public function getCategories(Request $request)
    {
        $query = $request->input('query', false);
        $pick = $request->input('pick', false);
        $additional = $request->input('additional', false);
        $orderBy = $additional['orderBy'] ?? false;

        // все категории
        if (!$query) {
            $response = $this->index(pick: $pick, additional: $additional);
        } else {
            $categoryId = $query['id'] ?? false;
            $chainUrl = $query['chainUrl'] ?? false;
            $productsFilter = $query['productsFilter'] ?? false;

            if (!$categoryId and $chainUrl)
                $categoryId = CatalogHelper::getIdByUrl($chainUrl);

            if (!$categoryId)
                return response()->json(false);

            $invertPick = $additional['invertPick'] ?? false;
            $categoryQuery = Category::where('id', $categoryId);

            if (!$pick) {
                $categoryQuery = $categoryQuery->with(['images', 'url'])->withCount(['products', 'productsWithColor']);

                $children = $categoryQuery->first()->descendants()->select('id', 'parent_id')->with('url')->withCount('products')->get();

                $productsQuery = $categoryQuery->first()->products()->with(['images', 'url']);

                if ($productsFilter)
                    $productsQuery = CatalogHelper::filter($productsQuery, $productsFilter);

                foreach ($children as $child) {
                    $childProductsQuery = $child->products()->with(['images', 'url']);

                    if ($productsFilter)
                        $childProductsQuery = CatalogHelper::filter($childProductsQuery, $productsFilter);

                    $productsQuery = $childProductsQuery->union($productsQuery);
                }

                if (isset($additional['orderBy'])) {
                    $productsQuery = CatalogHelper::setOrderBy($productsQuery, $additional['orderBy']);
                }

                if (isset($additional['limit'])) {
                    $perPage = $additional['limit'];
                    $currentPage = $additional['page'] ?? 1;

//                    if ($request->method() == 'GET')
//                        return view('test', ['data' => new ProductCollection($productsQuery->paginate(perPage: $perPage, page: $currentPage))]);

                    $response = CategoryResource::collection($categoryQuery->get())
                        ->additional([
//                            'subCategories' => CategoryCategoryResource::collection($children),
                            'products' => new ProductCollection($productsQuery->paginate(perPage: $perPage, page: $currentPage)),
//                            'filters' => (CheckPick::resource($pick, 'filters', $invertPick))
//                                ? CatalogHelper::getCategoryFilters(CategoryProductResource::collection($productsQuery->get()))
//                                : []
                        ]);

                } else {
                    $response = CategoryResource::collection($categoryQuery->get())
                        ->additional([
//                            'subCategories' => CategoryCategoryResource::collection($children),
                            'products' => CategoryProductResource::collection($productsQuery->get()),
//                            'filters' => (CheckPick::resource($pick, 'filters', $invertPick))
//                                ? CatalogHelper::getCategoryFilters(CategoryProductResource::collection($productsQuery->get()))
//                                : []
                        ]);
                }
            } else {

                $subCategories = $productsQuery = '';

                $categoryQuery = CheckPick::category($categoryQuery, $pick, $invertPick);

                if (!$invertPick) {
                    if (!isset($pick['subCategories']) or $pick['subCategories'] !== false) {
                        $children = $categoryQuery->first()->descendants()->withCount('products')->with('url')->get();

                        if (!isset($pick['products']) or $pick['products'] !== false) {
                            $productsQuery = $categoryQuery->first()->products()->with(['images', 'url']);

                            if ($productsFilter)
                                $productsQuery = CatalogHelper::filter($productsQuery, $productsFilter);

                            foreach ($children as $child) {
                                $childProductsQuery = $child->products()->with(['images', 'url']);

                                if ($productsFilter)
                                    $childProductsQuery = CatalogHelper::filter($childProductsQuery, $productsFilter);

                                $productsQuery = $childProductsQuery->union($productsQuery);
                            }
                        }

//                        $subCategories = CategoryCategoryResource::collection($children);

                    } else {
                        if (!isset($pick['products']) or $pick['products'] !== false) {
                            $categoryQuery = $categoryQuery->with('products');
                        }
                    }

                } else {
                    if (isset($pick['subCategories']) and $pick['subCategories'] === true) {
                        $children = $categoryQuery->first()->descendants()->withCount('products')->with('url')->get();

                        if (isset($pick['products'])) {
                            $productsQuery = $categoryQuery->first()->products()->with(['images', 'url']);

                            if ($productsFilter)
                                $productsQuery = CatalogHelper::filter($productsQuery, $productsFilter);

                            foreach ($children as $child) {
                                $childProductsQuery = $child->products()->with(['images', 'url']);

                                if ($productsFilter)
                                    $childProductsQuery = CatalogHelper::filter($childProductsQuery, $productsFilter);

                                $productsQuery = $childProductsQuery->union($productsQuery);
                            }
                        }

//                        $subCategories = CategoryCategoryResource::collection($children);
                    } else {
                        if (isset($pick['products'])) {
                            $categoryQuery = $categoryQuery->with('products');
                        }
                    }

                }

                if (isset($additional['orderBy'])) {
                    $productsQuery = CatalogHelper::setOrderBy($productsQuery, $additional['orderBy']);
                }

                if (isset($additional['limit'])) {
                    $perPage = $additional['limit'];
                    $currentPage = $additional['page'] ?? 1;

                    if (!$productsQuery) {
                        $products = new ProductCollection($categoryQuery->first()->products()->with('url')->paginate(perPage: $perPage, page: $currentPage));

                        if ($orderBy) {
                            $products = CatalogHelper::setSortBy(
                                $products,
                                $additional['orderBy']
                            );
                        }

                        $response = CategoryResource::collection($categoryQuery->get())->additional([
                            'products' => $products,
//                            'filters' => (CheckPick::resource($pick, 'filters', $invertPick))
//                                ? CatalogHelper::getCategoryFilters(CategoryProductResource::collection($categoryQuery->first()->products))
//                                : []
                        ]);
                    } else {
                        $response = CategoryResource::collection($categoryQuery->get())->additional([
//                            'subCategories' => ($subCategories) ?? [],
                            'products' => new ProductCollection($productsQuery->paginate(perPage: $perPage, page: $currentPage)),
//                            'filters' => (CheckPick::resource($pick, 'filters', $invertPick))
//                                ? CatalogHelper::getCategoryFilters(CategoryProductResource::collection($productsQuery->get()))
//                                : []
                        ]);
                    }
                } else {
                    $response = CategoryResource::collection($categoryQuery->get())->additional([
//                        'subCategories' => ($subCategories) ?? [],
                        'products' => ($productsQuery)
                            ? CategoryProductResource::collection($productsQuery->get())
                            : [],
//                        'filters' => (CheckPick::resource($pick, 'filters', $invertPick) and $productsQuery)
//                            ? CatalogHelper::getCategoryFilters(CategoryProductResource::collection($productsQuery->get()))
//                            : []
                    ]);
                }
            }
        }

        return $response;
    }

}
