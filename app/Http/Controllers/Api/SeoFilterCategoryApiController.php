<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Category\SeoFilterCategoryResource;
use App\Models\Category;
use App\Models\SeoFilterCategory;
use Illuminate\Http\Request;

class SeoFilterCategoryApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = $request->input('query');
        $category_id = $query['category_id'] ?? false;

        if (!$query or !$category_id)
            return response()->json(false);

        return new SeoFilterCategoryResource(Category::find($category_id));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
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
    public function show(Request $request)
    {
        $query = $request->input('query');
        $category_id = $query['category_id'] ?? false;
        $seo_url = $query['seo_url'] ?? false;

        if (!$query or !$category_id or !$seo_url)
            return response()->json(false);

        $filter = SeoFilterCategory::where('seo_url', $seo_url)->where('category_id', $category_id)->pluck('filter')->first();

        foreach (json_decode($filter) as $item=>$value) {
            dump($item);
            dump($value);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
