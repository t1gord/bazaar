<?php

namespace App\Http\Middleware;

use App\Helpers\Auth\UpdateJwt;
use App\Http\Resources\User\UserResource;
use App\Models\User;
use App\Models\UsersJwtToken;
use Carbon\Carbon;
use Closure;
use Config;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtUser
{

    public function handle($request, Closure $next)
    {
        $jwt = $request->input('jwt');
        $primary = $request->cookie('jwtPrimary') ?? ($jwt['primary'] ?? false);
        $refresh = $request->cookie('jwtRefresh') ?? ($jwt['refresh'] ?? false);

        if (!$primary) {
            return response()->json([
                'ok' => false,
                'error' => "jwt.primary is not found"
            ]);
        }

        if (!$refresh) {
            return response()->json([
                'ok' => false,
                'error' => "jwt.refresh is not found"
            ]);
        }

        $error = [];
        $decodedToken = false;

        try {
            $issetToken = UsersJwtToken::where('token', $primary)->where('type', 'primary')->first();

            if (!$issetToken) {
                $error['jwtPrimary'] = 'wrong';
            } else {
                $decodedToken = JWT::decode($primary, new Key(config('services.jwt.key'), 'HS256'));
            }
        } catch (\Exception $e) {
            $error['jwtPrimary'] = $e->getMessage();
        }

        try {
            if (!$decodedToken) {
                $issetToken = UsersJwtToken::where('token', $refresh)->where('type', 'refresh')->first();

                if (!$issetToken) {
                    $error['jwtRefresh'] = 'wrong';

                    return response()->json([
                        'ok' => false,
                        'error' => $error
                    ]);
                } else {
                    $decodedRefresh = JWT::decode($refresh, new Key(config('services.jwt.key'), 'HS256'));

                    $userId = $decodedRefresh->userId;

                    $jwt = UpdateJwt::primary($userId, expireAt: $issetToken->expire_at);

                    if (!$jwt) {
                        $error['UpdateJwt'] = 'must be provided oldToken or expireAt';

                        return response()->json([
                            'ok' => false,
                            'error' => $error,
                        ]);
                    }

                    $refreshJwt = UpdateJwt::refresh($userId, oldToken: $refresh, primary: $jwt);

                    $user = User::find($userId);

                    return response()->json([
                        'ok' => false,
                        'error' => $error,
                        'newJwt' => ['jwtPrimary' => $jwt, 'jwtRefresh' => $refreshJwt],
                        'user' => ($user) ? new UserResource($user) : 'user was not found'
                    ]);
                }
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

