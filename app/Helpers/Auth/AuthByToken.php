<?php
namespace App\Helpers\Auth;

use App\Models\UsersJwtToken;

/**
 * App\Helpers\Auth\AuthByToken
 *
 * @property int $id
 * @property int $user_id
 * @property string|null $token
 * @property string $type
 * @property int $expire_at
 * @property int $created_at
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder|AuthByToken newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AuthByToken newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AuthByToken query()
 * @method static \Illuminate\Database\Eloquent\Builder|AuthByToken whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AuthByToken whereExpireAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AuthByToken whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AuthByToken whereToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AuthByToken whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AuthByToken whereUserId($value)
 * @mixin \Eloquent
 */
class AuthByToken extends UsersJwtToken
{
    public static function getUser($token)
    {
        return self::where(['token' => $token])->first()->user;
    }
}
