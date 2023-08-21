<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class ProductsPrice
 *
 * @property int $product_id
 * @property float $opt_price
 * @property bool $percents
 * @property int $attribute_id
 * @property string $condition
 * @property Product $product
 * @property Attribute $attribute
 * @package App\Models
 * @method static \Illuminate\Database\Eloquent\Builder|ProductsPrice newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductsPrice newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductsPrice query()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductsPrice whereAttributeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductsPrice whereCondition($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductsPrice whereopt_price($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductsPrice wherePercents($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductsPrice whereProductId($value)
 * @mixin \Eloquent
 */
class ProductsPrice extends Model
{
    use HasFactory;

	protected $table = 'products_prices';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'product_id' => 'int',
		'opt_price' => 'float',
		'percents' => 'bool',
        'condition' => 'int'
	];

	protected $fillable = [
		'product_id',
		'opt_price',
		'percents',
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
