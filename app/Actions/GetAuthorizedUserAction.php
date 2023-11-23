<?php

namespace App\Actions;

use App\Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class GetAuthorizedUserAction
{
    /**
     * @param $request
     * @return User|null
     */
    public static function handle($request): ?User
    {
        $decodedToken = JWT::decode($request->input('jwt.primary'), new Key(config('services.jwt.key'), 'HS256'));

        return User::find($decodedToken->userId);
    }
}
