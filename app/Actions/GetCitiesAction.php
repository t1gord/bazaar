<?php

namespace App\Actions;

use App\Http\Resources\CityResource;
use App\Repositories\CityRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

/**
 * Class GetCitiesAction
 *
 * @package App\Actions
 */
class GetCitiesAction
{
    /**
     * @param Request $request
     * @param CityRepository $repository
     * @return CityResource|Collection
     */
    public function handle(Request $request, CityRepository $repository): CityResource|Collection
    {
        $id = $request->input('query.id');
        $code = $request->input('query.code');
        $all = $request->input('query.all', false);
        $limit = $request->input('additional.limit');
        $page = $request->input('additional.page', 1);
        $response = new Collection();


        if ($id !== null) {
            return new CityResource(
                $repository->getCityById($id)
            );
        }

        if ($code !== null) {
            return new CityResource(
                $repository->getCityByCode($code)
            );
        }

        if ($all === true) {
            $response->put('prioritized', CityResource::collection($repository->getPrioritizedCities()));
            $response->put('others', $repository->getCitiesWithStore());
            $response->put('citiesWithSklad', $repository->getOtherCities($limit, $page));
        }

        return $response;
    }
}
