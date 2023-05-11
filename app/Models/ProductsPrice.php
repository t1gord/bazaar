<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ProductsPrice
 * 
 * @property int $product_id
 * @property float $number
 * @property bool $percents
 * @property int $attribute_id
 * @property string $condition
 * 
 * @property ProductsProduct $products_product
 * @property AttributesAttribute $attributes_attribute
 *
 * @package App\Models
 */
class ProductsPrice extends Model
{
	protected $table = 'products_prices';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'product_id' => 'int',
		'number' => 'float',
		'percents' => 'bool',
		'attribute_id' => 'int'
	];

	protected $fillable = [
		'product_id',
		'number',
		'percents',
		'attribute_id',
		'condition'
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
