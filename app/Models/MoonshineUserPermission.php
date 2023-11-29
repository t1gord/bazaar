<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class MoonshineUserPermission
 *
 * @property int $id
 * @property int $moonshine_user_id
 * @property string $permissions
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property MoonshineUser $moonshine_user
 * @package App\Models
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineUserPermission newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineUserPermission newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineUserPermission query()
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineUserPermission whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineUserPermission whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineUserPermission whereMoonshineUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineUserPermission wherePermissions($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineUserPermission whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class MoonshineUserPermission extends Model
{
	protected $table = 'moonshine_user_permissions';

	protected $casts = [
		'moonshine_user_id' => 'int'
	];

	protected $fillable = [
		'moonshine_user_id',
		'permissions'
	];


    /**
     * @return BelongsTo
     */
	public function moonshine_user(): BelongsTo
    {
		return $this->belongsTo(MoonshineUser::class);
	}
}
