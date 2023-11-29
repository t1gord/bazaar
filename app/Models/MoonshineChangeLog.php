<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class MoonshineChangeLog
 *
 * @property int $id
 * @property int $moonshine_user_id
 * @property int $changelogable_id
 * @property string $changelogable_type
 * @property string $states_before
 * @property string $states_after
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property MoonshineUser $moonshine_user
 * @package App\Models
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineChangeLog newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineChangeLog newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineChangeLog query()
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineChangeLog whereChangelogableId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineChangeLog whereChangelogableType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineChangeLog whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineChangeLog whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineChangeLog whereMoonshineUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineChangeLog whereStatesAfter($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineChangeLog whereStatesBefore($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MoonshineChangeLog whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class MoonshineChangeLog extends Model
{
	protected $table = 'moonshine_change_logs';

	protected $casts = [
		'moonshine_user_id' => 'int',
		'changelogable_id' => 'int'
	];

	protected $fillable = [
		'moonshine_user_id',
		'changelogable_id',
		'changelogable_type',
		'states_before',
		'states_after'
	];


    /**
     * @return BelongsTo
     */
	public function moonshine_user(): BelongsTo
    {
		return $this->belongsTo(MoonshineUser::class);
	}
}
