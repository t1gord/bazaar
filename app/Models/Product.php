<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use \Illuminate\Database\Eloquent\Relations\BelongsToMany;
use \Illuminate\Database\Eloquent\Relations\HasOne;


/**
 * Class Product
 *
 * @property int $id
 * @property string $name
 * @property string|null $seo_title
 * @property string|null $seo_keywords
 * @property string|null $seo_description
 * @property string|null $description
 * @property string $seo_url
 * @property float $base_price
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $mysklad_uuid
 *
 * @property ProductsMedia $media
 * @property ProductsAttribute $products_attribute
 * @property ProductsCategory $products_category
 * @property ProductsPrice $products_price
 *
 * @package App\Models
 */

class Product extends Model
{
    use HasFactory;

    /**
     * Таблица БД, ассоциированная с моделью.
     *
     * @var string
     */
    protected $table = 'products_products';

    protected $casts = [
        'base_price' => 'float'
    ];

    protected $fillable = [
        'name',
        'seo_title',
        'seo_keywords',
        'seo_description',
        'description',
        'seo_url',
        'base_price',
        'mysklad_uuid'
    ];


    /**
     * Получить id медиафайлов для товара
     */
    public function media(): HasMany
    {
        return $this->hasMany(ProductsMedia::class);
    }

    /**
     * Получить картинки товара
     */
    public function images(): BelongsToMany
    {
        return $this->belongsToMany(Media::class, 'products_media');
    }


    /**
     * Получить категории для товара
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'products_categories');
    }


    /**
     * Получить атрибуты для товара
     */
    public function attributes(): BelongsToMany
    {
        return $this->belongsToMany(Attribute::class, 'products_attributes');
    }


    public function products_attribute(): HasOne
    {
        return $this->hasOne(ProductsAttribute::class, 'product_id');
    }


    public function products_category(): HasOne
    {
        return $this->hasOne(ProductsCategory::class, 'product_id');
    }


    public function products_price(): HasOne
    {
        return $this->hasOne(ProductsPrice::class, 'product_id');
    }
}
