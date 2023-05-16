<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CityResource;
use App\Models\City;
use Illuminate\Http\Request;

class CityApiController extends Controller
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
    public function show(City $city)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, City $city)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(City $city)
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
