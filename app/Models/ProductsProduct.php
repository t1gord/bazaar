<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ProductsProduct
 * 
 * @property int $id
 * @property string $name
 * @property string|null $seo_title
 * @property string|null $seo_keywords
 * @property string|null $seo_description
 * @property string|null $description
 * @property string $seo_url
 * @property float $base_price
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $mysklad_uuid
 * 
 * @property ProductsMedia $products_media
 * @property ProductsAttribute $products_attribute
 * @property ProductsCategory $products_category
 * @property ProductsPrice $products_price
 *
 * @package App\Models
 */
class ProductsProduct extends Model
{
	protected $table = 'products_products';

	protected $casts = [
		'base_price' => 'float'
	];

	protected $fillable = [
		'name',
		'seo_title',
		'seo_keywords',
		'seo_description',
		'description',
		'seo_url',
		'base_price',
		'mysklad_uuid'
	];

	public function products_media()
	{
		return $this->hasOne(ProductsMedia::class, 'product_id');
	}

	public function products_attribute()
	{
		return $this->hasOne(ProductsAttribute::class, 'product_id');
	}

	public function products_category()
	{
		return $this->hasOne(ProductsCategory::class, 'product_id');
	}

	public function products_price()
	{
		return $this->hasOne(ProductsPrice::class, 'product_id');
	}
}
