<?php

namespace App\Helpers\Auth;


use App\Models\UsersJwtToken;

/**
 * Вспомогательный класс для обновления JWT токенов
 */
class UpdateJwt
{

    /**
     * Метод для обновления primary jwt токена
     * @param int $userId
     * @param string|null $oldToken
     * @param int|null $expireAt
     * @return string
     */
    public static function primary(int $userId, string $oldToken = null, int $expireAt = null): string
    {
        if ($oldToken !== null) {
            UsersJwtToken::where('user_id', $userId)->where('token', $oldToken)->where('type', 'primary')->delete();
        } elseif ($expireAt !== null) {
            UsersJwtToken::where('user_id', $userId)->where('expire_at', $expireAt)->where('type', 'primary')->delete();
        } else {
            return false;
        }

        return GenerateJwt::primary($userId);
    }


    /** Метод для обновления refresh jwt токена
     * @param int $userId
     * @param string $oldToken
     * @param string $primary
     * @return string
     */
    public static function refresh(int $userId, string $oldToken, string $primary): string
    {
        UsersJwtToken::where('user_id', $userId)->where('token', $oldToken)->where('type', 'refresh')->delete();

        return GenerateJwt::refresh($userId, $primary);
    }
}
