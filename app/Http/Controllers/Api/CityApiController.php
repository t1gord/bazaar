<?php

namespace App\Http\Controllers\Api;

use App\Actions\GetCitiesAction;
use App\Http\Requests\CityRequest;
use App\Repositories\CityRepository;
use Illuminate\Http\JsonResponse;

class CityApiController extends ApiController
{
    /**
     * Получить список городов или один город по id/code
     *
     * @param CityRequest $request
     * @param GetCitiesAction $getCitiesAction
     * @param CityRepository $cityRepository
     * @return JsonResponse
     */
    public function getCities(
        CityRequest     $request,
        GetCitiesAction $getCitiesAction,
        CityRepository  $cityRepository
    ): JsonResponse
    {
        return $this->sendResponse($getCitiesAction->handle($request, $cityRepository));
    }
}
