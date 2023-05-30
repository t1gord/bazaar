<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PromoblockMain
 * 
 * @property int $id
 * @property string $title
 * 
 * @property Collection|SliderMain[] $slider_mains
 *
 * @package App\Models
 */
class PromoblockMain extends Model
{
	protected $table = 'promoblock_main';
	public $timestamps = false;

	protected $fillable = [
		'title'
	];

	public function slider_mains()
	{
		return $this->hasMany(SliderMain::class);
	}
}
