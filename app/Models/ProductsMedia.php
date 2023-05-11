<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ProductsMedia
 * 
 * @property int $media_id
 * @property int $product_id
 * 
 * @property MediaMedia $media_media
 * @property ProductsProduct $products_product
 *
 * @package App\Models
 */
class ProductsMedia extends Model
{
	protected $table = 'products_media';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'media_id' => 'int',
		'product_id' => 'int'
	];

	protected $fillable = [
		'media_id',
		'product_id'
	];

	public function media_media()
	{
		return $this->belongsTo(MediaMedia::class, 'media_id');
	}

	public function products_product()
	{
		return $this->belongsTo(ProductsProduct::class, 'product_id');
	}
}
