<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class ProductsPrice
 *
 * @property int $product_id
 * @property float|null $opt_price
 * @property float|null $discount
 * @property bool|null $percents
 * @property int|null $condition
 * @property Product $product
 * @property Attribute $attribute
 * @package App\Models
 * @method static \Illuminate\Database\Eloquent\Builder|ProductsPrice newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductsPrice newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductsPrice query()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductsPrice whereAttributeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductsPrice whereCondition($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductsPrice whereNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductsPrice wherePercents($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductsPrice whereProductId($value)
 * @property int $id
 * @method static \Illuminate\Database\Eloquent\Builder|ProductsPrice whereDiscount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductsPrice whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductsPrice whereOptPrice($value)
 * @mixin \Eloquent
 */
class ProductsPrice extends Model
{
    use HasFactory;

	protected $table = 'products_prices';
	public $timestamps = false;

	protected $casts = [
		'product_id' => 'int',
        'opt_price' => 'float',
		'discount' => 'float',
		'percents' => 'bool',
        'condition' => 'int'
	];

	protected $fillable = [
		'product_id',
		'opt_price',
		'discount',
		'percents',
		'condition'
	];


    /**
     * @return BelongsTo
     */
	public function product(): belongsTo
	{
		return $this->belongsTo(Product::class, 'product_id');
	}


    /**
     * @return BelongsTo
     */
	public function attribute(): belongsTo
	{
		return $this->belongsTo(Attribute::class, 'attribute_id');
	}
}
