<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Cdek;
use App\Http\Requests\CdekRequest;
use Illuminate\Http\JsonResponse;

class CdekApiController extends ApiController
{
    /**
     * Получить список стран
     *
     * @return array|JsonResponse
     */
    public function countries(): array|JsonResponse
    {
        $res = Cdek::auth(config('services.cdek.clientId'), config('services.cdek.clientSecret'));
        if (array_key_exists('jwt', $res)) {
            $jwt = $res['jwt'];

            return Cdek::getCountries($jwt);
        } else {
            return response()->json([
                'ok' => false,
                'error' => 'no authorized by CDEK'
            ]);
        }
    }


    /**
     * Получить регионы
     *
     * @param CdekRequest $request
     * @return array|false[]|JsonResponse
     */
    public function regions(CdekRequest $request): array|JsonResponse
    {
        $res = Cdek::auth(config('services.cdek.clientId'), config('services.cdek.clientSecret'));

        if (array_key_exists('jwt', $res)) {
            $jwt = $res['jwt'];

            return Cdek::getRegions($jwt, $request->input('query.countryCode'));
        } else {
            return response()->json([
                'ok' => false,
                'error' => 'no authorized by CDEK'
            ]);
        }
    }


    /**
     * @param CdekRequest $request
     * @return array|JsonResponse
     */
    public function cities(CdekRequest $request): array|JsonResponse
    {
        $regionCode = $request->input('query.regionCode', false);
        $cityName = $request->input('query.cityName', false);
        $countryCode = $request->input('query.countryCode', false);

        $res = Cdek::auth(config('services.cdek.clientId'), config('services.cdek.clientSecret'));
        if (array_key_exists('jwt', $res)) {
            $jwt = $res['jwt'];

            return Cdek::getCities(
                jwt: $jwt,
                countryCode: $countryCode,
                regionCode: $regionCode,
                city: $cityName
            );
        } else {
            return response()->json([
                'ok' => false,
                'error' => 'no authorized by CDEK'
            ]);
        }
    }


    /**
     * @param CdekRequest $request
     * @return array|JsonResponse
     */
    public function pvzs(CdekRequest $request): array|JsonResponse
    {
        $cityCodes = $request->input('query.cityCodes', []);
        $postalCode = $request->input('query.postalCode', false);
        $pvzCode = $request->input('query.pvzCode', false);

        $res = Cdek::auth(config('services.cdek.clientId'), config('services.cdek.clientSecret'));
        if (array_key_exists('jwt', $res)) {
            $jwt = $res['jwt'];

            return Cdek::getOffices(
                jwt: $jwt,
                cityCodes: $cityCodes,
                postalCode: $postalCode,
                pvzCode: $pvzCode,
                isHandout: true
            );
        } else {
            return $this->sendError(
                (isset($res['result']) ?? false) ? $res['result'] : 'no authorized by CDEK'
            );
        }
    }


    /**
     * @param CdekRequest $request
     * @return array|JsonResponse
     */
    public function calculateProductShip(CdekRequest $request): array|JsonResponse
    {
        $fromLocation = $request->input('query.fromCityCode', 44); // 44 - Москва
        $toLocation = $request->input('query.toCityCode', false);

        $res = Cdek::auth(config('services.cdek.clientId'), config('services.cdek.clientSecret'));
        if (array_key_exists('jwt', $res)) {
            $jwt = $res['jwt'];

            return Cdek::calcTariff(jwt: $jwt, from: $fromLocation,to: $toLocation);
        } else {
            return response()->json([
                'ok' => false,
                'error' => 'no authorized by CDEK'
            ]);
        }
    }


    /**
     * @param CdekRequest $request
     * @return array|JsonResponse
     */
    public function orderStatus(CdekRequest $request): array|JsonResponse
    {
        $uuid = $request->input('query.uuid', false);

        $res = Cdek::auth(config('services.cdek.clientId'), config('services.cdek.clientSecret'));
        if (array_key_exists('jwt', $res)) {
            $jwt = $res['jwt'];

            return Cdek::getOrderStatus(jwt: $jwt, uuid: $uuid);
        } else {
            return response()->json([
                'ok' => false,
                'error' => 'no authorized by CDEK'
            ]);
        }
    }
}
