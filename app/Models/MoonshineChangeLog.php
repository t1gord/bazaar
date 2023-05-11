<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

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
 * 
 * @property MoonshineUser $moonshine_user
 *
 * @package App\Models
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

	public function moonshine_user()
	{
		return $this->belongsTo(MoonshineUser::class);
	}
}
