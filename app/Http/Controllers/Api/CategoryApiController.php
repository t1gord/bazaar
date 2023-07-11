<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Pagination\Paginator;

class CategoryApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($pick = null): AnonymousResourceCollection
    {
        $query = Category::query();

        $makeHidden = self::checkPick($query, $pick);

        if (!empty($makeHidden)) {
            return CategoryResource::collection($query->get()->makeHidden($makeHidden));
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
    public function show(string $id, $pick = null): AnonymousResourceCollection
    {
        $query = Category::where('id', $id);

        $makeHidden = self::checkPick($query, $pick);

        if (!empty($makeHidden)) {
            return CategoryResource::collection($query->get()->makeHidden($makeHidden));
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
    public function children($id, $pick = null): AnonymousResourceCollection
    {
        $query = Category::query()
            ->where('parent_id', $id);

        $makeHidden = self::checkPick($query, $pick);

        if (!empty($makeHidden)) {
            return CategoryResource::collection($query->get()->makeHidden($makeHidden));
        }

        return CategoryResource::collection($query->get());
    }


    /**
     * Make response for Api-request from Front-end
     */
    public function getCategories(Request $request)
    {
        $query = $request->input('query', false);
        $pick = $request->input('pick', false);

        // все категории
        if (!$query) {
            $response = $this->index($pick);

            // дерево для десктопа
//                $response = Category::with('images')
//                    ->get()
//                    ->toTree();
        } else {
            if (!$pick) {
                $category = $this->show($query['id']);
                $children = $this->children($query['id']);

                $response = $category->put('categories', $children);

            } else {
                $response = $this->show($query['id'], $pick);

                if (isset($pick['categories']) && $pick['categories'] !== false) {
                    $children = $this->children($query['id'], $pick['categories']);
                    $response = $response->put('categories', $children);
                }
            }
        }

        return $response;
    }

    /**
     * Check additional params of Api-request
     */
    private function checkPick($query, $pick): array
    {
        $makeHidden = [];

        if (!isset($pick['images']) or $pick['images'] !== false) {
            $query->with('images');
        }

        if (!isset($pick['products']) or $pick['products'] !== false) {
            $query->with('products');
        }

        if (!isset($pick['productsCount']) or $pick['productsCount'] !== false) {
            $query->withCount('products');
        }

        if ($pick && is_array($pick)) {
            foreach ($pick as $col => $value) {
                if ($value === false) {
                    $makeHidden[] = $col;
                }
            }
        }

        return $makeHidden;
    }
}
