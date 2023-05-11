<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ProductsCategory
 * 
 * @property int $product_id
 * @property int $category_id
 * 
 * @property ProductsProduct $products_product
 * @property CategoriesCategory $categories_category
 *
 * @package App\Models
 */
class ProductsCategory extends Model
{
	protected $table = 'products_categories';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'product_id' => 'int',
		'category_id' => 'int'
	];

	protected $fillable = [
		'product_id',
		'category_id'
	];

	public function products_product()
	{
		return $this->belongsTo(ProductsProduct::class, 'product_id');
	}

	public function categories_category()
	{
		return $this->belongsTo(CategoriesCategory::class, 'category_id');
	}
}
