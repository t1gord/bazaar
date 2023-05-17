<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SliderMain
 * 
 * @property int $id
 * @property string $header
 * @property string|null $subheader
 * @property string $image
 * @property string|null $link
 *
 * @package App\Models
 */
class SliderMain extends Model
{
	protected $table = 'slider_main';
	public $timestamps = false;

	protected $fillable = [
		'header',
		'subheader',
		'image',
		'link'
	];
}
