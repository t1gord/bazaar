<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CityResource;
use App\Models\City;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CityApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function getCities(Request $request): mixed
    {
        $query = $request->input('query');

        if (!$query) {
            $prioritizedCities = City::where('priority', '>', 0)
                ->orderBy('priority', 'asc')
                ->get();

            $otherCities = City::where('priority', 0)
                ->orderBy('name', 'asc')
                ->get();

            return [
                'data' => [
                    'prioritized' => CityResource::collection($prioritizedCities),
                    'others' => CityResource::collection($otherCities)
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

        return CityResource::collection(collect());
    }
}
