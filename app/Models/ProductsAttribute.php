<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class ProductsAttribute
 *
 * @property int $product_id
 * @property int $attribute_id
 *
 * @property Product $product
 * @property Attribute $attribute
 *
 * @package App\Models
 */

class ProductsAttribute extends Model
{
    use HasFactory;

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

    /**
     * Получить продукт
     */
    public function product(): BelongsTo
    {
        return $this->BelongsTo(Product::class);
    }

    /**
     * Получить категорию
     */
    public function attribute(): BelongsTo
    {
        return $this->BelongsTo(Attribute::class);
    }
}
