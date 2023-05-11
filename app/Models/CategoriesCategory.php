<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class CategoriesCategory
 * 
 * @property int $id
 * @property string $name
 * @property string|null $seo_title
 * @property string|null $seo_keywords
 * @property string|null $seo_description
 * @property string|null $description
 * @property string $seo_url
 * @property int $_lft
 * @property int $_rgt
 * @property int|null $parent_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $mysklad_uuid
 * 
 * @property CategoriesMedia $categories_media
 * @property ProductsCategory $products_category
 *
 * @package App\Models
 */
class CategoriesCategory extends Model
{
	protected $table = 'categories_categories';

	protected $casts = [
		'_lft' => 'int',
		'_rgt' => 'int',
		'parent_id' => 'int'
	];

	protected $fillable = [
		'name',
		'seo_title',
		'seo_keywords',
		'seo_description',
		'description',
		'seo_url',
		'_lft',
		'_rgt',
		'parent_id',
		'mysklad_uuid'
	];

	public function categories_media()
	{
		return $this->hasOne(CategoriesMedia::class, 'category_id');
	}

	public function products_category()
	{
		return $this->hasOne(ProductsCategory::class, 'category_id');
	}
}
