<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Api\CatalogHelper;
use App\Helpers\Api\CheckPick;
use App\Http\Controllers\Controller;
use App\Http\Resources\Category\CategoryCategoryResource;
use App\Http\Resources\Category\CategoryResource;
use App\Http\Resources\Category\FilterLinksCategoryResource;
use App\Http\Resources\Category\TypeMenuFilterCategoryResource;
use App\Http\Resources\Product\CategoryProductResource;
use App\Http\Resources\Product\ProductCollection;
use App\Models\Category;
use App\Models\SeoFilterCategory;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CategoryApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($pick = false, $additional = false): AnonymousResourceCollection
    {
        $query = Category::where('parent_id', null);

        $invertPick = $additional['invertPick'] ?? false;

        $query = CheckPick::category($query, $pick, $invertPick);


        // Добавляем к пунктам меню 1 уровня ссылки на Seo фильтры: Новинки, Хиты, Распродажа
        $menu = $additional['menu'] ?? false;

        $menuFilters = ['leftovers', 'sale', 'novinki'];

        $menuFilterTypes = \App\Models\SeoFilterCategory::where('filter_type', '!=', null)->select('filter_type')->distinct()->get();

        if ($menu) {
            return CategoryCategoryResource::collection($query->get())->additional([
                'menu_filters' => FilterLinksCategoryResource::collection(SeoFilterCategory::whereIn('seo_url', $menuFilters)->get()),
                'filter_types' => TypeMenuFilterCategoryResource::collection($menuFilterTypes)
            ]);
        }


        return CategoryResource::collection($query->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
     * Update the specified resource in storage.
     */
    public function filter($attribute_id, $value_id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        //
    }

    /**
     * Дерево дочерних категорий (для десктопа?)
     */
    public function childrenTree($id)
    {
        return Category::find($id)
            ->descendants()
            ->with('images')
            ->get()
            ->toTree();
    }


    /**
     * Дочерние категории (первые потомки)
     */
    public function children($id, $pick = false, $additional = false): AnonymousResourceCollection
    {
        $query = Category::query()
            ->where('parent_id', $id);

        $invertPick = $additional['invertPick'] ?? false;

        $pick = $pick['pick'] ?? false;

        $properties = CheckPick::category($query, $pick, $invertPick);

        if (!empty($properties)) {
            return CategoryResource::collection($query->get()->makeHidden($properties));
        }

        return CategoryResource::collection($query->get());
    }


    /**
     * old method (delete?)
     *
     * public function old_getCategories(Request $request)
     * {
     * $query = $request->input('query', false);
     * $pick = $request->input('pick', false);
     * $additional = $request->input('additional', false);
     *
     * // все категории
     * if (!$query) {
     * $response = $this->index(pick: $pick, additional: $additional);
     *
     * // дерево для десктопа
     * //                $response = Category::with('images')
     * //                    ->get()
     * //                    ->toTree();
     * } else {
     * if (!$pick) {
     * $category = $this->show($query['id'], additional: $additional);
     * $children = $this->children($query['id'], additional: $additional);
     *
     * $response = $category->put('categories', $children);
     *
     * } else {
     * $response = $this->show($query['id'], $pick, $additional);
     *
     * if (isset($pick['categories']) && $pick['categories'] !== false) {
     * $children = $this->children($query['id'], $pick['categories'], $additional);
     * $response = $response->put('categories', $children);
     * }
     * }
     * }
     *
     * return $response;
     * }
     */


    public function getCategories(Request $request): AnonymousResourceCollection
    {
        $query = $request->input('query', false);
        $pick = $request->input('pick', false);
        $additional = $request->input('additional', false);

        // все категории
        if (!$query) {
            $response = $this->index(pick: $pick, additional: $additional);
        } else {
            $invertPick = $additional['invertPick'] ?? false;
            $categoryQuery = Category::where('id', $query['id']);

            if (!$pick) {
                $categoryQuery = $categoryQuery->with('images');

                $children = $categoryQuery->first()->descendants()->withCount('products')->get();

                $productsQuery = $categoryQuery->first()->products()->with('images');

                foreach ($children as $child) {
                    $childProductsQuery = $child->products()->with('images');
                    $productsQuery = $childProductsQuery->union($productsQuery);
                }

                if (isset($additional['orderBy'])) {
                    $productsQuery = CatalogHelper::setOrderBy($productsQuery, $additional['orderBy']);
                }

                if (isset($additional['limit'])) {
                    $perPage = $additional['limit'];
                    $currentPage = $additional['page'] ?? 1;

                    $response = CategoryResource::collection($categoryQuery->get())
                        ->additional([
                            'subCategories' => CategoryCategoryResource::collection($children),
                            'products' => new ProductCollection($productsQuery->paginate(perPage: $perPage, page: $currentPage)),
                            'filters' => (CheckPick::resource($pick, 'filters', $invertPick))
                                ? CatalogHelper::getCategoryFilters(CategoryProductResource::collection($productsQuery->get()))
                                : []
                        ]);

                } else {
                    $response = CategoryResource::collection($categoryQuery->get())
                        ->additional([
                            'subCategories' => CategoryCategoryResource::collection($children),
                            'products' => CategoryProductResource::collection($productsQuery->get()),
                            'filters' => (CheckPick::resource($pick, 'filters', $invertPick))
                                ? CatalogHelper::getCategoryFilters(CategoryProductResource::collection($productsQuery->get()))
                                : []
                        ]);
                }
            } else {

                $subCategories = $productsQuery = '';

                $categoryQuery = CheckPick::category($categoryQuery, $pick, $invertPick);

                if (!$invertPick) {
                    if (!isset($pick['categories']) or $pick['categories'] !== false) {
                        $children = $categoryQuery->first()->descendants()->withCount('products')->get();

                        if (!isset($pick['products']) or $pick['products'] !== false) {
                            $productsQuery = $categoryQuery->first()->products()->with('images');

                            foreach ($children as $child) {
                                $childProductsQuery = $child->products()->with('images');
                                $productsQuery = $childProductsQuery->union($productsQuery);
                            }

                        }

                        $subCategories = CategoryCategoryResource::collection($children);

                    } else {
                        if (!isset($pick['products']) or $pick['products'] !== false) {
                            $categoryQuery = $categoryQuery->with('products');
                        }
                    }

                } else {
                    if (isset($pick['categories']) and $pick['categories'] === true) {
                        $children = $categoryQuery->first()->descendants()->withCount('products')->get();

                        if (isset($pick['products'])) {
                            $productsQuery = $categoryQuery->first()->products()->with('images');

                            foreach ($children as $child) {
                                $childProductsQuery = $child->products()->with('images');
                                $productsQuery = $childProductsQuery->union($productsQuery);
                            }

                        }

                        $subCategories = CategoryCategoryResource::collection($children);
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
                        $response = CategoryResource::collection($categoryQuery->paginate(perPage: $perPage, page: $currentPage))->additional([
                            'subCategories' => ($subCategories) ?? [],
                        ]);
                    } else {
                        $response = CategoryResource::collection($categoryQuery->get())->additional([
                            'subCategories' => ($subCategories) ?? [],
                            'products' => new ProductCollection($productsQuery->paginate(perPage: $perPage, page: $currentPage)),
                            'filters' => (CheckPick::resource($pick, 'filters', $invertPick))
                                ? CatalogHelper::getCategoryFilters(CategoryProductResource::collection($productsQuery->get()))
                                : []
                        ]);
                    }
                } else {
                    $response = CategoryResource::collection($categoryQuery->get())->additional([
                        'subCategories' => ($subCategories) ?? [],
                        'products' => ($productsQuery)
                            ? CategoryProductResource::collection($productsQuery->get())
                            : [],
                        'filters' => (CheckPick::resource($pick, 'filters', $invertPick))
                            ? CatalogHelper::getCategoryFilters(CategoryProductResource::collection($productsQuery->get()))
                            : []
                    ]);
                }
            }
        }

        return $response;
    }

}
