<?php
namespace App\Helpers\Auth;

use App\Models\UsersJwtToken;

class AuthByToken extends UsersJwtToken
{
    public static function getUser($token)
    {
        return self::where(['token' => $token])->first()->user;
    }
}
