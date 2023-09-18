<?php

namespace App\Helpers\Auth;


use App\Models\UsersJwtToken;

class UpdateJwt
{

    public static function primary($userId, $oldToken = false, $expireAt = false): string
    {
        if ($oldToken) {
            UsersJwtToken::where('user_id', $userId)->where('token', $oldToken)->where('type', 'primary')->delete();
        } elseif ($expireAt) {
            UsersJwtToken::where('user_id', $userId)->where('expire_at', $expireAt)->where('type', 'primary')->delete();
        } else {
            return false;
        }

        return GenerateJwt::primary($userId);
    }


    public static function refresh($userId, $oldToken, $primary): string
    {
        UsersJwtToken::where('user_id', $userId)->where('token', $oldToken)->where('type', 'refresh')->delete();

        return GenerateJwt::refresh($userId, $primary);
    }
}
