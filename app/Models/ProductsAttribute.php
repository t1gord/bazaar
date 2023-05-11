<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ProductsAttribute
 * 
 * @property int $product_id
 * @property int $attribute_id
 * 
 * @property ProductsProduct $products_product
 * @property AttributesAttribute $attributes_attribute
 *
 * @package App\Models
 */
class ProductsAttribute extends Model
{
	protected $table = 'products_attributes';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'product_id' => 'int',
		'attribute_id' => 'int'
	];

	protected $fillable = [
		'product_id',
		'attribute_id'
	];

	public function products_product()
	{
		return $this->belongsTo(ProductsProduct::class, 'product_id');
	}

	public function attributes_attribute()
	{
		return $this->belongsTo(AttributesAttribute::class, 'attribute_id');
	}
}
