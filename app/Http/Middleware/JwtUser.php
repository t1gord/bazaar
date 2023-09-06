<?php

namespace App\Http\Middleware;

use App\Helpers\Auth\UpdateJwt;
use App\Helpers\CheckQuery;
use App\Models\UsersJwtToken;
use Carbon\Carbon;
use Closure;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtUser
{
//    public function handleOld($request, Closure $next)
//    {
//        $token = $request->cookie('jwt_token');
//        $refreshToken = $request->cookie('jwt_refresh');
//
//        try {
//            $decodedToken = JWT::decode($token, new Key(env('JWT_KEY'), 'HS256'));
//            $decodedTokenArray = (array)$decodedToken;
//
//            if ($decodedTokenArray["type"] == UsersJwtToken::TYPE_PRIMARY) {
//
//                $jwtToken = UsersJwtToken::where([
//                    'user_id' => $decodedTokenArray['userId'],
//                    'token' => $token,
//                    'type' => UsersJwtToken::TYPE_PRIMARY
//                ])
//                    ->where('expire_at', '>', Carbon::now()->timestamp)
//                    ->first();
//
//                if ($jwtToken->expire_at < Carbon::now()->timestamp) {
//
//                    $decodedRefresh = JWT::decode($refreshToken, new Key(env('JWT_KEY'), 'HS256'));
//                    $decodedRefreshArray = (array)$decodedRefresh;
//
//                    $existRefresh = UsersJwtToken::where([
//                        'user_id' => $decodedRefreshArray['userId'],
//                        'token' => $refreshToken,
//                        'type' => UsersJwtToken::TYPE_REFRESH
//                    ])
//                        ->where('expire_at', '>', Carbon::now()->timestamp)
//                        ->first();
//
//                    if (!$existRefresh) {
//                        return response()->json([
//                            'ok' => false,
//                            'error' => 'Access is denied refresh not found'
//                        ], 403);
//                    }
//                }
//
//                if (!$jwtToken) {
//                    return response()->json([
//                        'ok' => false,
//                        'error' => 'Access is denied token not found 1'
//                    ], 403);
//                }
//
//                session([
//                    'user_id' => $decodedTokenArray['userId']
//                ]);
//            }
//        } catch (\Exception $e) {
//            return response()->json([
//                'ok' => false,
//                'error' => 'Access is denied token not found',
//                'exception' => $e->getMessage()
//            ], 403);
//        }
//
//        return $next($request);
//    }


    public function handle($request, Closure $next)
    {
        $token = $request->cookie('jwtPrimary');
        $refreshToken = $request->cookie('jwtRefresh');

        if (!$token) {
            return response()->json([
                'ok' => false,
                'error' => "cookie.jwtPrimary is not found"
            ]);
        }

        if (!$refreshToken) {
            return response()->json([
                'ok' => false,
                'error' => "cookie.jwtRefresh is not found"
            ]);
        }

        $error = [];
        $decodedToken = false;

        try {
//            $decodedToken = JWT::decode($token, new Key(env('JWT_KEY'), 'HS256'));
            $decodedToken = JWT::decode($token, new Key('d65f7d81-89cd-44e2-a735-00e807ebd05e', 'HS256'));
        } catch (\Exception $e) {
            $error['jwtPrimary'] = $e->getMessage();
        }

        try {
            if (!$decodedToken) {
//                $decodedRefresh = JWT::decode($refreshToken, new Key(env('JWT_KEY'), 'HS256'));
                $decodedRefresh = JWT::decode($refreshToken, new Key('d65f7d81-89cd-44e2-a735-00e807ebd05e', 'HS256'));

                $jwt = UpdateJwt::primary($decodedRefresh->userId);

                $refreshJwt = UpdateJwt::refresh($decodedRefresh->userId);

                return response()->json([
                    'ok' => false,
                    'error' => $error,
                    'newJwt' => ['jwtPrimary' => $jwt, 'jwtRefresh' => $refreshJwt]
                ]);
            }
        } catch (\Exception $e) {
            $error['jwtRefresh'] = $e->getMessage();

            return response()->json([
                'ok' => false,
                'error' => $error,
            ], 403);
        }

        return $next($request);
    }
}

