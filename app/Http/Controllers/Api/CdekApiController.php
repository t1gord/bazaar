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
use Illuminate\Http\Request;
use App\Helpers\Auth\AuthByToken;

class CdekApiController extends Controller
{
    public function countries(Request $request)
    {
        $res = Cdek::auth(env('CDEK_CLIENT_ID'), env('CDEK_CLIENT_SECRET'));
        if (array_key_exists('jwt', $res)) {
            $jwt = $res['jwt'];
            $countries = Cdek::getCountries($jwt);
            return $countries;
        } else {
            return "error";
        }
    }

    public function regions(Request $request)
    {
        $res = Cdek::auth(env('CDEK_CLIENT_ID'), env('CDEK_CLIENT_SECRET'));
        if (array_key_exists('jwt', $res)) {
            $jwt = $res['jwt'];
            $countries = Cdek::getRegions($jwt, $request->country_code);
            return $countries;
        } else {
            return "error";
        }
    }

    public function cities(Request $request)
    {
        $res = Cdek::auth(env('CDEK_CLIENT_ID'), env('CDEK_CLIENT_SECRET'));
        if (array_key_exists('jwt', $res)) {
            $jwt = $res['jwt'];
            $countries = Cdek::getCities($jwt, $request->region_code);
            return $countries;
        } else {
            return "error";
        }
    }

    public function pvzs(Request $request)
    {
        $res = Cdek::auth(env('CDEK_CLIENT_ID'), env('CDEK_CLIENT_SECRET'));
        if (array_key_exists('jwt', $res)) {
            $jwt = $res['jwt'];
            $countries = Cdek::getOffices($jwt, $request->city_code);
            return $countries;
        } else {
            return "error";
        }
    }

    public function calculateProductShip(Request $request)
    {
        return 'ok';
    }
}
