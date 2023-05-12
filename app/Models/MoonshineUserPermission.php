<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class MoonshineUserPermission
 * 
 * @property int $id
 * @property int $moonshine_user_id
 * @property string $permissions
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property MoonshineUser $moonshine_user
 *
 * @package App\Models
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

	public function moonshine_user()
	{
		return $this->belongsTo(MoonshineUser::class);
	}
}
