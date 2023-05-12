<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class MoonshineSocialite
 * 
 * @property int $id
 * @property int $moonshine_user_id
 * @property string $driver
 * @property string $identity
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property MoonshineUser $moonshine_user
 *
 * @package App\Models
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

	public function moonshine_user()
	{
		return $this->belongsTo(MoonshineUser::class);
	}
}
