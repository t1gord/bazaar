<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Api\CheckPick;
use App\Http\Controllers\Controller;
use App\Http\Resources\Category\CategoryCollection;
use App\Http\Resources\Category\CategoryResource;
use App\Http\Resources\Product\ProductCollection;
use App\Http\Resources\Product\ProductResource;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CategoryApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($pick = false, $additional = false): AnonymousResourceCollection
    {
        $query = Category::query();

        $invertPick = $additional['invertPick'] ?? false;

        $query = CheckPick::category($query, $pick, $invertPick);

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
    public function update(Request $request, Category $category)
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
     * Дерево дочерних категорий (для десктопа)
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
     * Make response for Api-request from Front-end
     */
    public function old_getCategories(Request $request)
    {
        $query = $request->input('query', false);
        $pick = $request->input('pick', false);
        $additional = $request->input('additional', false);

        // все категории
        if (!$query) {
            $response = $this->index(pick: $pick, additional: $additional);

            // дерево для десктопа
//                $response = Category::with('images')
//                    ->get()
//                    ->toTree();
        } else {
            if (!$pick) {
                $category = $this->show($query['id'], additional: $additional);
                $children = $this->children($query['id'], additional: $additional);

                $response = $category->put('categories', $children);

            } else {
                $response = $this->show($query['id'], $pick, $additional);

                if (isset($pick['categories']) && $pick['categories'] !== false) {
                    $children = $this->children($query['id'], $pick['categories'], $additional);
                    $response = $response->put('categories', $children);
                }
            }
        }

        return $response;
    }



    public function getCategories(Request $request)
    {
        $query = $request->input('query', false);
        $pick = $request->input('pick', false);
        $additional = $request->input('additional', false);

        // все категории
        if (!$query) {
            $response = $this->index(pick: $pick, additional: $additional);

            // дерево для десктопа
//                $response = Category::with('images')
//                    ->get()
//                    ->toTree();
        } else {
            $invertPick = $additional['invertPick'] ?? false;
            $categoryQuery = Category::where('id', $query['id']);

            if (!$pick) {

                $children = $categoryQuery->first()->descendants()->withCount('products')->get();

                $productsQuery = $categoryQuery->first()->products()->with('images');

                foreach ($children as $child) {
                    $childProductsQuery = $child->products()->with('images');
                    $productsQuery = $childProductsQuery->union($productsQuery);
                }


                $response = CategoryResource::collection($categoryQuery->get())
                    ->additional([
                        'children' => CategoryResource::collection($children),
                        'products' => ProductResource::collection($productsQuery->get()),
                    ]);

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

                        $subCategories = CategoryResource::collection($children);

                    } else {
                        if (!isset($pick['products']) or $pick['products'] !== false) {
                            $categoryQuery = $categoryQuery->with('products');
                        }
                    }

                } else {
                    if (isset($pick['categories']) and $pick['categories'] === true) {
                        $children = $categoryQuery->first()->descendants()->withCount('products')->get();

                        if (isset($pick['products']) and $pick['products'] === true) {
                            $productsQuery = $categoryQuery->first()->products()->with('images');

                            foreach ($children as $child) {
                                $childProductsQuery = $child->products()->with('images');
                                $productsQuery = $childProductsQuery->union($productsQuery);
                            }

                        }

                        $subCategories = CategoryResource::collection($children);
                    } else {
                        if (isset($pick['products']) and $pick['products'] === true) {
                            $categoryQuery = $categoryQuery->with('products');
                        }
                    }

                }

                if (isset($additional['limit'])) {
                    $perPage = $additional['limit'];
                    $currentPage = $additional['page'] ?? 1;

                    $response = CategoryResource::collection($categoryQuery->get())->additional([
                        'subCategories' => ($subCategories) ?? [],
                        'products' => ($productsQuery) ? new ProductCollection($productsQuery->paginate(perPage: $perPage, page: $currentPage)) : []
                    ]);

                } else {
                    $response = CategoryResource::collection($categoryQuery->get())->additional([
                        'subCategories' => ($subCategories) ?? [],
                        'products' => ($productsQuery) ? ProductResource::collection($productsQuery->get()) : []
                    ]);
                }


//                if ($subCategories) {
//                    $response->additional([
//                        'subCategories' => $subCategories
//                    ]);
//                }

//                if ($productsQuery) {
//                    if (isset($additional['limit'])) {
//                        $perPage = $additional['limit'];
//                        $currentPage = $additional['page'] ?? 1;
//
//                        $response->additional([
//                            'products' => new ProductCollection($productsQuery->paginate(perPage: $perPage, page: $currentPage))
//                        ]);
//
//                    } else {
//                        $response = $response->additional([
//                            'products' => ProductResource::collection($productsQuery->get())
//                        ]);
//                    }
//                }

//                $children = $categoryQuery->first()->descendants()->withCount('products')->get();
//
//
//                $productsQuery = $categoryQuery->first()->products()->with('images');
//
//                foreach ($children as $child) {
//                    $childProductsQuery = $child->products()->with('images');
//                    $productsQuery = $childProductsQuery->union($productsQuery);
//                }

//                return new ProductCollection($products->paginate(perPage: 5, page: 6));
//
//                $response = new CategoryCollection($q->get());

            }
        }

        return $response;
    }

}
