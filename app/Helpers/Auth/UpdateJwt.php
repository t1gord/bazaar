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

        return GenerateJwt::primary($userId);
    }


    public static function refresh($userId, $nbf = false): string
    {
        UsersJwtToken::where('user_id', $userId)->where('type', 'refresh')->delete();

        return GenerateJwt::refresh($userId, $nbf);
    }
}
