<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Laravel\Scout\Searchable;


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
 * @property Media $images
 * @property Category $categories
 * @property Attribute $attributes
 * @property ProductsAttribute $attribute_id
 * @property ProductsCategory $categories_id
 * @property ProductsPrice $discount_price
 *
 * @package App\Models
 */

class Product extends Model
{
    use HasFactory;
    use Searchable;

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


    public function searchableAs(): string
    {
        return 'product_index';
    }


    public function toSearchableArray(): array
    {
        return [
            'id' => (int) $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'base_price' => (float) $this->base_price,
        ];
    }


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


    public function attribute_id(): HasOne
    {
        return $this->hasOne(ProductsAttribute::class, 'product_id');
    }


    public function categories_id(): HasMany
    {
        return $this->HasMany(ProductsCategory::class, 'product_id');
    }


    public function discount_price(): HasOne
    {
        return $this->hasOne(ProductsPrice::class, 'product_id');
    }
}
