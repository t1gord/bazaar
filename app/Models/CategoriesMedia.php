<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CategoriesMedia
 * 
 * @property int $media_id
 * @property int $category_id
 * 
 * @property MediaMedia $media_media
 * @property CategoriesCategory $categories_category
 *
 * @package App\Models
 */
class CategoriesMedia extends Model
{
	protected $table = 'categories_media';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'media_id' => 'int',
		'category_id' => 'int'
	];

	protected $fillable = [
		'media_id',
		'category_id'
	];

	public function media_media()
	{
		return $this->belongsTo(MediaMedia::class, 'media_id');
	}

	public function categories_category()
	{
		return $this->belongsTo(CategoriesCategory::class, 'category_id');
	}
}
