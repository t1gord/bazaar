<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\CityCollection;
use App\Http\Resources\CityResource;
use App\Models\City;
use Illuminate\Http\Request;

class CityApiController extends ApiController
{
    /**
     * Display a listing of the resource.
     */
    public function getCities(Request $request): mixed
    {
        $query = $request->input('query');
        $additional = $request->input('additional');

        if (!$query) {
            $prioritizedCities = City::where('priority', '>', 0)
                ->orderBy('priority')
                ->get();

            $citiesWithSklad = City::where('sklad', true)
                ->orderBy('priority', 'desc')
                ->select(['id', 'name', 'address'])
                ->get();

            if (isset($additional['limit'])) {
                $limit = $additional['limit'];
                $page = $additional['page'] ?? 1;

                $otherCities = new CityCollection(
                    City::where('priority', 0)
                        ->orderBy('name', 'asc')
                        ->paginate(perPage: $limit, page: $page)
                );

            } else {
                $otherCities = CityResource::collection(
                    City::where('priority', 0)
                        ->orderBy('name', 'asc')
                        ->get()
                );
            }

            return [
                'data' => [
                    'prioritized' => CityResource::collection($prioritizedCities),
                    'others' => $otherCities,
                    'citiesWithSklad' => $citiesWithSklad,
                ]
            ];
        }

        if (isset($query['id'])) {
            $city = City::find($query['id']);
            if ($city) {
                return new CityResource($city);
            }
        }

        if (isset($query['code'])) {
            $city = City::where('slug', $query['code'])->first();
            if ($city) {
                return new CityResource($city);
            }
        }

        if (isset($query['name'])) {
            $city = City::where('name', "like", $query['name'] . '%')->first();
            if ($city) {
                return new CityResource($city);
            }
        }


        return CityResource::collection(collect());
    }
}
