<?php
namespace App\Helpers\Auth;

use App\Models\UsersJwtToken;

class AuthByToken
{
    public static function getUser($token)
    {
        return UsersJwtToken::where(['token' => $token])->first()->user;
    }
}
