<?php

namespace App\Http\Controllers\Api;

use App\Helper\JWToken;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UsersJwtToken;
use Carbon\Carbon;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;

class UserApiController extends Controller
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
//    public function show(City $city)
//    {
//        //
//    }
//
//    /**
//     * Update the specified resource in storage.
//     */
//    public function update(Request $request, City $city)
//    {
//        //
//    }
//
//    /**
//     * Remove the specified resource from storage.
//     */
//    public function destroy(City $city)
//    {
//        //
//    }
    public function auth(Request $request)
    {
        $login = $request->input("login", false);
        $pass = $request->input("password", false);
        if (!$login || !$pass) {
            return false;
        }
        $user = User::where(function ($query) use ($login) {
            $query->where(['email' => $login])
                ->orWhere(['name' => $login]);
        })->first();
        if (!$user) {
            return false;
        }
        if (!password_verify($pass, $user->password)) {
            return false;
        }
        UsersJwtToken::where(['user_id' => $user->id])->delete();
        $nowTimestamp = Carbon::now()->timestamp;

        $token = new UsersJwtToken();
        $token->user_id = $user->id;
        $token->type = UsersJwtToken::TYPE_PRIMARY;
        $token->save();

        $refreshToken = new UsersJwtToken();
        $refreshToken->user_id = $user->id;
        $refreshToken->type = UsersJwtToken::TYPE_REFRESH;
        $refreshToken->save();

        $payloadPrimary = [
            'sub' => 'user',
            'exp' => Carbon::now()->addDay()->timestamp,
            'nbf' => Carbon::now()->subSecond()->timestamp,
            'jti' => $token->id,
            'userId' => $user->id,
            'type' => UsersJwtToken::TYPE_PRIMARY
        ];

        $jwt = JWT::encode($payloadPrimary, env('JWT_KEY'), 'HS256');
        $token->token = $jwt;
        $token->expire_at = $payloadPrimary['exp'];
        $token->created_at = $nowTimestamp;
        $token->save();

        $payloadRefresh = [
            'sub' => 'user',
            'exp' => Carbon::now()->addDays(2)->timestamp,
            'nbf' => $payloadPrimary['nbf'],//$payloadPrimary['exp'],
            'jti' => $refreshToken->id,
            'userId' => $user->id,
            'type' => UsersJwtToken::TYPE_REFRESH
        ];

        $refreshJwt = JWT::encode($payloadRefresh, env('JWT_KEY'), 'HS256');
        $refreshToken->token = $refreshJwt;
        $refreshToken->expire_at = $payloadRefresh['exp'];
        $refreshToken->created_at = $nowTimestamp;
        $refreshToken->save();

        $return = new \stdClass();
        $return->jwt = $jwt;
        $return->refresh_jwt = $refreshJwt;

        return $return;
    }

    public function refreshToken(Request $request)
    {
        $token = $_SERVER['HTTP_JWT'] ?? "";
        try {
            $decoded = JWT::decode($token, new Key(env('JWT_KEY'), 'HS256'));
        $decoded_array = (array) $decoded;
        if ($decoded_array["type"] == UsersJwtToken::TYPE_REFRESH) {
            $esxistRefreshToken = UsersJwtToken::where([
                'user_id' => $decoded_array['userId'],
                'token' => $token,
                'type' => UsersJwtToken::TYPE_REFRESH
            ])->where('expire_at', '>', Carbon::now()->timestamp)
                ->first();
            if ($esxistRefreshToken) {
                UsersJwtToken::where(['user_id' => $decoded_array['userId']])->delete();

                $nowTimestamp = Carbon::now()->timestamp;

                $token = new UsersJwtToken();
                $token->user_id = $decoded_array['userId'];
                $token->type = UsersJwtToken::TYPE_PRIMARY;
                $token->save();

                $refreshToken = new UsersJwtToken();
                $refreshToken->user_id = $decoded_array['userId'];
                $refreshToken->type = UsersJwtToken::TYPE_REFRESH;
                $refreshToken->save();

                $payloadPrimary = [
                    'sub' => 'user',
                    'exp' => Carbon::now()->addDay()->timestamp,
                    'nbf' => Carbon::now()->subSecond()->timestamp,
                    'jti' => $token->id,
                    'userId' => $decoded_array['userId'],
                    'type' => UsersJwtToken::TYPE_PRIMARY
                ];

                $jwt = JWT::encode($payloadPrimary, env('JWT_KEY'), 'HS256');
                $token->token = $jwt;
                $token->expire_at = $payloadPrimary['exp'];
                $token->created_at = $nowTimestamp;
                $token->save();

                $payloadRefresh = [
                    'sub' => 'user',
                    'exp' => Carbon::now()->addDays(2)->timestamp,
                    'nbf' => $payloadPrimary['exp'],
                    'jti' => $refreshToken->id,
                    'userId' => $decoded_array['userId'],
                    'type' => UsersJwtToken::TYPE_REFRESH
                ];

                $refreshJwt = JWT::encode($payloadRefresh, env('JWT_KEY'), 'HS256');
                $refreshToken->token = $refreshJwt;
                $refreshToken->expire_at = $payloadRefresh['exp'];
                $refreshToken->created_at = $nowTimestamp;
                $refreshToken->save();

                $return = new \stdClass();
                $return->jwt = $jwt;
                $return->refresh_jwt = $refreshJwt;

                return $return;
            } else {
                return "false";
            }
        }
        return "false";
        } catch (\Exception $e) {
            return "false";
        }
    }
}
