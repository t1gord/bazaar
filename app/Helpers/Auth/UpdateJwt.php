<?php

namespace App\Helpers\Auth;


use App\Models\UsersJwtToken;
use Carbon\Carbon;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class UpdateJwt
{

    public static function primary($userId): string
    {
        UsersJwtToken::where('user_id', $userId)->where('type', 'primary')->delete();

        $nowTimestamp = Carbon::now()->timestamp;

        $token = new UsersJwtToken();
        $token->user_id = $userId;
        $token->type = UsersJwtToken::TYPE_PRIMARY;
        $token->save();

        $payloadPrimary = [
            'sub' => 'user',
            'exp' => Carbon::now()->addDay()->timestamp,
            'nbf' => Carbon::now()->subSecond()->timestamp,
            'jti' => $token->id,
            'userId' => $userId,
            'type' => UsersJwtToken::TYPE_PRIMARY
        ];

//        $jwt = JWT::encode($payloadPrimary, env('JWT_KEY'), 'HS256');
        $jwt = JWT::encode($payloadPrimary, 'd65f7d81-89cd-44e2-a735-00e807ebd05e', 'HS256');

        $token->token = $jwt;
        $token->expire_at = $payloadPrimary['exp'];
        $token->created_at = $nowTimestamp;
        $token->save();

        return $jwt;
    }


    public static function refresh($userId, $nbf = false): string
    {
        UsersJwtToken::where('user_id', $userId)->where('type', 'refresh')->delete();

        $nowTimestamp = Carbon::now()->timestamp;

        if (!$nbf) {
            $jwt = UsersJwtToken::where('user_id', $userId)->where('type', 'primary')->first();

//            $nbf = JWT::decode($jwt->token, new Key(env('JWT_KEY'), 'HS256'))->nbf;
            $nbf = JWT::decode($jwt->token, new Key('d65f7d81-89cd-44e2-a735-00e807ebd05e', 'HS256'))->nbf;
        }

        $refreshToken = new UsersJwtToken();
        $refreshToken->user_id = $userId;
        $refreshToken->type = UsersJwtToken::TYPE_REFRESH;
        $refreshToken->save();

        $payloadRefresh = [
            'sub' => 'user',
            'exp' => Carbon::now()->addDays(30)->timestamp,
            'nbf' => $nbf,
            'jti' => $refreshToken->id,
            'userId' => $userId,
            'type' => UsersJwtToken::TYPE_REFRESH
        ];

//        $refreshJwt = JWT::encode($payloadRefresh, env('JWT_KEY'), 'HS256');
        $refreshJwt = JWT::encode($payloadRefresh, 'd65f7d81-89cd-44e2-a735-00e807ebd05e', 'HS256');

        $refreshToken->token = $refreshJwt;
        $refreshToken->expire_at = $payloadRefresh['exp'];
        $refreshToken->created_at = $nowTimestamp;
        $refreshToken->save();
        $refreshToken->refresh();

        return $refreshJwt;
    }
}
