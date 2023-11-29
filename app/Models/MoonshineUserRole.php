<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class MoonshineUserRole
 *
 * @property int $id
 * @property string $name
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Collection|MoonshineUser[] $moonshine_users
 * @package App\Models
 * @property-read int|null $moonshine_users_count
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineUserRole newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineUserRole newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineUserRole query()
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineUserRole whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineUserRole whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineUserRole whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineUserRole whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class MoonshineUserRole extends Model
{
	protected $table = 'moonshine_user_roles';

	protected $fillable = [
		'name'
	];


    /**
     * @return HasMany
     */
	public function moonshine_users(): HasMany
    {
		return $this->hasMany(MoonshineUser::class);
	}
}
