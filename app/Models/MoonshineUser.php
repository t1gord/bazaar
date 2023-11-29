<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class MoonshineUser
 *
 * @property int $id
 * @property int $moonshine_user_role_id
 * @property string $email
 * @property string $password
 * @property string $name
 * @property string|null $avatar
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property MoonshineUserRole $moonshine_user_role
 * @property Collection|MoonshineChangeLog[] $moonshine_change_logs
 * @property Collection|MoonshineUserPermission[] $moonshine_user_permissions
 * @property Collection|MoonshineSocialite[] $moonshine_socialites
 * @package App\Models
 * @property-read int|null $moonshine_change_logs_count
 * @property-read int|null $moonshine_socialites_count
 * @property-read int|null $moonshine_user_permissions_count
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineUser newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineUser newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineUser query()
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineUser whereAvatar($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineUser whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineUser whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineUser whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineUser whereMoonshineUserRoleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineUser whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineUser wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineUser whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineUser whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class MoonshineUser extends Model
{
	protected $table = 'moonshine_users';

	protected $casts = [
		'moonshine_user_role_id' => 'int'
	];

	protected $hidden = [
		'password',
		'remember_token'
	];

	protected $fillable = [
		'moonshine_user_role_id',
		'email',
		'password',
		'name',
		'avatar',
		'remember_token'
	];


    /**
     * @return BelongsTo
     */
	public function moonshine_user_role(): BelongsTo
    {
		return $this->belongsTo(MoonshineUserRole::class);
	}


    /**
     * @return HasMany
     */
	public function moonshine_change_logs(): HasMany
    {
		return $this->hasMany(MoonshineChangeLog::class);
	}


    /**
     * @return HasMany
     */
	public function moonshine_user_permissions(): HasMany
    {
		return $this->hasMany(MoonshineUserPermission::class);
	}


    /**
     * @return HasMany
     */
	public function moonshine_socialites(): HasMany
    {
		return $this->hasMany(MoonshineSocialite::class);
	}
}
