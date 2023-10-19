<?php

namespace App\Helpers\Auth;

use App\Models\UsersJwtToken;
use Carbon\Carbon;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

/**
 * Вспомогательный класс для генерации JWT токенов
 */
class GenerateJwt
{
    /**
     * Метод генерирует primary jwt токен
     * @param int $userId
     * @return string
     */
    public static function primary(int $userId): string
    {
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

        $jwt = JWT::encode($payloadPrimary, config('services.jwt.key'), 'HS256');

        $token->token = $jwt;
        $token->expire_at = $payloadPrimary['exp'];
        $token->created_at = $nowTimestamp;
        $token->save();

        return $jwt;
    }


    /** Метод генерирует refresh jwt токен
     * @param int $userId
     * @param string|null $primary
     * @return string
     */
    public static function refresh(int $userId, string $primary = null): string
    {
        $nowTimestamp = Carbon::now()->timestamp;

        if ($primary === null) {
            $primary = UsersJwtToken::where('user_id', $userId)->where('type', 'primary')->first();
        }

        $nbf = JWT::decode($primary, new Key(config('services.jwt.key'), 'HS256'))->nbf;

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

        $refreshJwt = JWT::encode($payloadRefresh, config('services.jwt.key'), 'HS256');

        $refreshToken->token = $refreshJwt;
        $refreshToken->expire_at = $payloadRefresh['exp'];
        $refreshToken->created_at = $nowTimestamp;
        $refreshToken->save();
        $refreshToken->refresh();

        return $refreshJwt;
    }
}
