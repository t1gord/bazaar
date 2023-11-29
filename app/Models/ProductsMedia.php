<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class ProductsMedia
 *
 * @property int $media_id
 * @property int $product_id
 * @property Media $media_media
 * @property Product $products_product
 * @package App\Models
 * @property-read \App\Models\Media $media
 * @property-read \App\Models\Product $product
 * @method static \Illuminate\Database\Eloquent\Builder|ProductsMedia newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductsMedia newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductsMedia query()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductsMedia whereMediaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductsMedia whereProductId($value)
 * @mixin \Eloquent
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


    /**
     * @return BelongsTo
     */
    public function media(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'media_id');
    }

    
    /**
     * @return BelongsTo
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
