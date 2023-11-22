<?php

namespace App\Actions;

use App\Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class GetAuthorizedUser
{
    public static function handle($request)
    {
        $decodedToken = JWT::decode($request->input('jwt.primary'), new Key(config('services.jwt.key'), 'HS256'));

        return User::find($decodedToken->userId);
    }
}
