<?php

namespace App\Http\Controllers\Api;

use App\Helper\JWToken;
use App\Helpers\Cdek;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UsersJwtToken;
use Carbon\Carbon;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Helpers\Auth\AuthByToken;

class CdekApiController extends ApiController
{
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

    public function regions(Request $request)
    {
        $res = Cdek::auth(config('services.cdek.clientId'), config('services.cdek.clientSecret'));
        if (array_key_exists('jwt', $res)) {
            $jwt = $res['jwt'];

            return Cdek::getRegions($jwt, $request->country_code);
        } else {
            return response()->json([
                'ok' => false,
                'error' => 'no authorized by CDEK'
            ]);
        }
    }

    public function cities(Request $request): array|JsonResponse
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

    public function pvzs(Request $request): array|JsonResponse
    {
        $query = $request->input('query', []);
        $cityCodes = $query['cityCodes'] ?? [];
        $postalCode = $query['postalCode'] ?? false;

        $res = Cdek::auth(config('services.cdek.clientId'), config('services.cdek.clientSecret'));
        if (array_key_exists('jwt', $res)) {
            $jwt = $res['jwt'];

            return Cdek::getOffices(
                jwt: $jwt,
                cityCodes: $cityCodes,
                postalCode: $postalCode,
                isHandout: true
            );
        } else {
            return response()->json([
                'ok' => false,
                'error' => 'no authorized by CDEK'
            ]);
        }
    }

    public function calculateProductShip(Request $request): array|JsonResponse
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

    public function orderStatus(Request $request): array|JsonResponse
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
