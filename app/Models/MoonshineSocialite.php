<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class MoonshineSocialite
 *
 * @property int $id
 * @property int $moonshine_user_id
 * @property string $driver
 * @property string $identity
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property MoonshineUser $moonshine_user
 * @package App\Models
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineSocialite newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineSocialite newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineSocialite query()
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineSocialite whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineSocialite whereDriver($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineSocialite whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineSocialite whereIdentity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineSocialite whereMoonshineUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineSocialite whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class MoonshineSocialite extends Model
{
	protected $table = 'moonshine_socialites';

	protected $casts = [
		'moonshine_user_id' => 'int'
	];

	protected $fillable = [
		'moonshine_user_id',
		'driver',
		'identity'
	];


    /**
     * @return BelongsTo
     */
	public function moonshine_user(): BelongsTo
    {
		return $this->belongsTo(MoonshineUser::class);
	}
}
