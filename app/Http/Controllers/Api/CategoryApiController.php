<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Api\CheckPick;
use App\Http\Controllers\Controller;
use App\Http\Resources\Category\CategoryCollection;
use App\Http\Resources\Category\CategoryResource;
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

        $properties = CheckPick::category($query, $pick, $invertPick);

        if (!empty($properties)) {
            return CategoryResource::collection($query->get()->makeHidden($properties));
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


    /**
     * TEST. TODO: delete!
     */
    public function testCategories(Request $request)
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
                $q = Category::where('id', $query['id']);

                $invertPick = $additional['invertPick'] ?? false;

                $q = CheckPick::category($q, $pick, $invertPick);

//                $response = new CategoryCollection($q->get());
//                $response = new CategoryResource($q->first());
                $response = new CategoryCollection($q->get());



//                $children = $this->children($query['id'], additional: $additional);
//
//                $response = $category->put('categories', $children);

            } else {
                $q = Category::where('id', $query['id']);

                $invertPick = $additional['invertPick'] ?? false;

                $q = CheckPick::category($q, $pick, $invertPick);

                $response = new CategoryCollection($q->get());
//
//                if (isset($pick['categories']) && $pick['categories'] !== false) {
////                    $children = $this->children($query['id'], $pick['categories'], $additional);
//                    $children = $this->childrenTree($query['id']);
//                    $response = $response->put('categories', $children);
//                }
            }
        }

        return $response;
    }

}
