<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class ProductsPrice
 *
 * @property int $product_id
 * @property float $number
 * @property bool $percents
 * @property int $attribute_id
 * @property string $condition
 *
 * @property Product $product
 * @property Attribute $attribute
 *
 * @package App\Models
 */
class ProductsPrice extends Model
{
    use HasFactory;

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

	public function product(): belongsTo
	{
		return $this->belongsTo(Product::class, 'product_id');
	}

	public function attribute(): belongsTo
	{
		return $this->belongsTo(Attribute::class, 'attribute_id');
	}
}
