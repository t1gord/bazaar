<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class UsersJwtToken
 *
 * @property int $id
 * @property int $user_id
 * @property string|null $token
 * @property string $type
 * @property int $expire_at
 * @property int $created_at
 * @property User $user
 * @package App\Models
 * @method static \Illuminate\Database\Eloquent\Builder|UsersJwtToken newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UsersJwtToken newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UsersJwtToken query()
 * @method static \Illuminate\Database\Eloquent\Builder|UsersJwtToken whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UsersJwtToken whereExpireAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UsersJwtToken whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UsersJwtToken whereToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UsersJwtToken whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UsersJwtToken whereUserId($value)
 * @mixin \Eloquent
 */
class UsersJwtToken extends Model
{
	protected $table = 'users_jwt_tokens';
	public $timestamps = false;

	protected $casts = [
		'user_id' => 'int',
		'expire_at' => 'int'
	];

	protected $hidden = [
		'token'
	];

	protected $fillable = [
		'user_id',
		'token',
		'type',
		'expire_at'
	];

    const TYPE_PRIMARY = "primary";
    const TYPE_REFRESH = "refresh";

    
    /**
     * @return BelongsTo
     */
	public function user(): BelongsTo
    {
		return $this->belongsTo(User::class);
	}
}
