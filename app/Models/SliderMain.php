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
 * @property int|null $promoblock_main_id
 * 
 * @property PromoblockMain|null $promoblock_main
 *
 * @package App\Models
 */
class SliderMain extends Model
{
	protected $table = 'slider_main';
	public $timestamps = false;

	protected $casts = [
		'promoblock_main_id' => 'int'
	];

	protected $fillable = [
		'header',
		'subheader',
		'image',
		'link',
		'promoblock_main_id'
	];

	public function promoblock_main()
	{
		return $this->belongsTo(PromoblockMain::class);
	}
}
