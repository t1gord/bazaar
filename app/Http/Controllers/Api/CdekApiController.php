<?php

namespace App\Http\Controllers\Api;

use App\Helper\JWToken;
use App\Helpers\Cdek;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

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
     * @param Request $request
     * @return array|false[]|JsonResponse
     */
    public function regions(Request $request): array|JsonResponse //TODO: встроить валидацию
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

    public function cities(Request $request): array|JsonResponse  //TODO: встроить валидацию
    {
        $query = $request->input('query', false);
        $regionCode = $query['regionCode'] ?? false;
        $cityName = $query['cityName'] ?? false;
        $countryCode = $query['countryCode'] ?? false;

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

    public function pvzs(Request $request): array|JsonResponse  //TODO: встроить валидацию
    {
        $query = $request->input('query', []);
        $cityCodes = $query['cityCodes'] ?? [];
        $postalCode = $query['postalCode'] ?? false;
        $pvzCode = $query['pvzCode'] ?? false;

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

    public function calculateProductShip(Request $request): array|JsonResponse  //TODO: встроить валидацию
    {
        $query = $request->input('query', false);
        $fromLocation = $query['fromCityCode'] ?? 44; // 44 - Москва
        $toLocation = $query['toCityCode'] ?? false;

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

    public function orderStatus(Request $request): array|JsonResponse  //TODO: встроить валидацию
    {
        $query = $request->input('query', false);
        $uuid = $query['uuid'] ?? false;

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
