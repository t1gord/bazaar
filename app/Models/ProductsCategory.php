<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class ProductsCategory
 *
 * @property int $product_id
 * @property int $category_id
 * @property Product $product
 * @property Category $category
 * @package App\Models
 * @method static \Illuminate\Database\Eloquent\Builder|ProductsCategory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductsCategory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductsCategory query()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductsCategory whereCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductsCategory whereProductId($value)
 * @mixin \Eloquent
 */

class ProductsCategory extends Model
{
    use HasFactory;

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
    public function category(): BelongsTo
    {
        return $this->BelongsTo(Category::class);
    }
}
