<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\CityRequest;
use App\Http\Resources\CityCollection;
use App\Http\Resources\CityResource;
use App\Models\City;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;

class CityApiController extends ApiController
{
    /**
     * Получить список городов или один город по id/code
     *
     * @param CityRequest $request
     * @return JsonResponse
     */
    public function getCities(CityRequest $request): JsonResponse
    {

        $limit = $request->input('additional.limit');
        $page = $request->input('additional.page', 1);


        if ($request->input('query.id')) {
            return $this->sendResponse(
                new CityResource(City::find($request->input('query.id')))
            );
        }


        if ($request->input('query.code')) {
            return $this->sendResponse(
                new CityResource(City::where('slug', $request->input('query.code'))->first())
            );
        }


        if ($request->input('query.all')) {
            $prioritizedCities = City::where('priority', '>', 0)
                ->orderBy('priority')
                ->get();

            $citiesWithSklad = City::where('sklad', true)
                ->orderBy('priority', 'desc')
                ->select(['id', 'name', 'address'])
                ->get();

            if ($limit) {
                $otherCities = new CityCollection(
                    City::where('priority', 0)
                        ->orderBy('name')
                        ->paginate(perPage: $limit, page: $page)
                );

            } else {
                $otherCities = CityResource::collection(
                    City::where('priority', 0)
                        ->orderBy('name')
                        ->get()
                );
            }

            $response = new Collection();

            $response->put('prioritized', CityResource::collection($prioritizedCities));
            $response->put('others', $otherCities);
            $response->put('citiesWithSklad', $citiesWithSklad);

            return $this->sendResponse($response);
        }

        return $this->sendResponse(new Collection());
    }
}
