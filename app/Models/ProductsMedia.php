<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class ProductsMedia
 *
 * @property int $media_id
 * @property int $product_id
 *
 * @property Media $media_media
 * @property Product $products_product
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

    public function media(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'media_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
