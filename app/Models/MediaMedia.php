<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class MediaMedia
 * 
 * @property int $id
 * @property string $file_name
 * @property string $path
 * 
 * @property ProductsMedia $products_media
 * @property CategoriesMedia $categories_media
 *
 * @package App\Models
 */
class MediaMedia extends Model
{
	protected $table = 'media_media';
	public $timestamps = false;

	protected $fillable = [
		'file_name',
		'path'
	];

	public function products_media()
	{
		return $this->hasOne(ProductsMedia::class, 'media_id');
	}

	public function categories_media()
	{
		return $this->hasOne(CategoriesMedia::class, 'media_id');
	}
}
