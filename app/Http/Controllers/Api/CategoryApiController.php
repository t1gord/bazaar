<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CategoryApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
        $query = Category::query()
            ->where('id', $id);

        $makeHidden = self::checkPick($query, $pick);

        if (!empty($makeHidden)) {
            return CategoryResource::collection($query->with('images')->get()->makeHidden($makeHidden));
        }

        return CategoryResource::collection($query->with('images')->get());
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
            return CategoryResource::collection($query->with('images')->get()->makeHidden($makeHidden));
        }

        return CategoryResource::collection($query->with('images')->get());
    }


    /**
     * Make response for Api-request from Front-end
     */
    public function getCategories(Request $request)
    {
        $query = $request->query('query');
        $pick = $request->query('pick');

        // все категории
        if (!$query) {
            if (!$pick) {
                $response = Category::with('images')
                    ->get()
                    ->toTree();
            } else {
                $response = Category::with('images')
                    ->get()
                    ->toTree();
                $response->put('pick', ['pick']);
            }

        } else {
            // если нет pick
            if (!$pick) {
                $category = $this->show($query['id']);
                $children = $this->children($query['id']);

                $response = $category->put('categories', $children);

            } else {
                $category = $this->show($query['id'], $pick);
                $children = $this->children($query['id'], $pick['categories']);

                $response = $category->put('categories', $children);
                $response->put('pick', ['pick']);
            }
        }

        return $response;
    }

    private function checkPick($query, $pick)
    {
        $makeHidden = [];

        if (!isset($pick['products']) or $pick['products'] !== 'false') {
            $query->with('products');
        }

        foreach ($pick as $col => $value) {
            if ($value === 'false') {
                $makeHidden[] = $col;
            }
        }

        return $makeHidden;
    }
}
