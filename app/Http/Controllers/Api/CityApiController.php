<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CityResource;
use App\Models\CategoriesMedia;
use App\Models\Category;
use App\Models\City;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CityApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
//        $categories = Category::with('children')->where('parent_id', null)->get();
//        return CategoryResource::collection($categories);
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
    public function show(Category $category)
    {
        //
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

    public function getWithPagination(Request $request)
    {
        $laravelDefault = false;

        if ($laravelDefault) {
            return CityResource::collection(City::paginate());
        } else {
            $limit = $request->input('count', 10);
            $offset = $request->input('offset', 0);

            $return = new \stdClass();
            $return->count = City::all()->count();
            $return->data = City::where('id', '>', 0)->limit($limit)->offset($offset)->orderBy('name', 'asc')->get()->toArray();
            return $return;
        }
    }
}
