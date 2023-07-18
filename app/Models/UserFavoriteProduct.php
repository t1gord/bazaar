<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class UserFavoriteProduct
 *
 * @property int $user_id
 * @property int $product_id
 *
 * @property User $user
 * @property Product $products_product
 *
 * @package App\Models
 */
class UserFavoriteProduct extends Model
{
	protected $table = 'user_favorite_products';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'user_id' => 'int',
		'product_id' => 'int'
	];

	protected $fillable = [
		'user_id',
		'product_id'
	];

	public function user(): BelongsTo
    {
		return $this->belongsTo(User::class);
	}

	public function product(): BelongsTo
    {
		return $this->belongsTo(Product::class, 'product_id');
	}
}
