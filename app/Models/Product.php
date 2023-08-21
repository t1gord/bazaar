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
 * @property ProductsMedia $media
 * @property Media $images
 * @property Category $categories
 * @property Attribute $attributes
 * @property ProductAttribute $attribute_id
 * @property ProductsCategory $categories_id
 * @property ProductsPrice $personalDiscount
 * @property ProductsPrice $discountPrices
 * @package App\Models
 * @property-read int|null $attributes_count
 * @property-read int|null $categories_count
 * @property-read int|null $categories_id_count
 * @property-read int|null $discount_prices_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $favoriteForUsers
 * @property-read int|null $favorite_for_users_count
 * @property-read mixed $personal_discount_price
 * @property-read mixed $volume_discount_prices
 * @property-read int|null $images_count
 * @property-read int|null $media_count
 * @method static \Database\Factories\ProductFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Product newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Product newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Product query()
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereBasePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereMyskladUuid($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereSeoDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereSeoKeywords($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereSeoTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereSeoUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereUpdatedAt($value)
 * @mixin \Eloquent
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

    protected $appends = [
        'personal_discount_price',
        'volume_discount_prices'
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
            'code' => $this->seo_url,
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
    public function attributes(): HasMany
    {
        return $this->hasMany(ProductAttribute::class );
    }



    public function categories_id(): HasMany
    {
        return $this->HasMany(ProductsCategory::class, 'product_id');
    }


    public function personalDiscount(): HasOne
    {
        return $this->hasOne(ProductsPrice::class, 'product_id')->where('attribute_id', 4);
    }


    public function discountPrices(): hasMany
    {
        return $this->hasMany(ProductsPrice::class, 'product_id');
    }


    public function optPrice(): hasOne
    {
        return $this->hasOne(ProductsPrice::class, 'product_id')->whereNull('discount');
    }

    /**
     * Set personal discount price field
     */
    public function getPersonalDiscountPriceAttribute(): array
    {
        if ($this->personalDiscount) {
            if ($this->personalDiscount->percents) {
                return [
                    'price' => round($this->base_price - (($this->base_price * $this->personalDiscount->number)/100), 2),
                    'discount' => $this->personalDiscount->number . '%',
                    'type' => 'percent',
                    'condition' => $this->personalDiscount->condition
                ];
            }

            return [
                'price' => round(($this->base_price - $this->personalDiscount->number), 2),
                'discount' => $this->personalDiscount->number . '₽',
                'type' => 'number',
                'condition' => $this->personalDiscount->condition
            ];
        }

        return [];
    }

    /**
     * Set discount prices field
     */
    public function getVolumeDiscountPricesAttribute(): array
    {
        $return = [];

        if ($this->personalDiscount) {
            foreach ($this->discountPrices as $price) {
                if ($price->percents) {
                    $return[] = [
                        'price' => round($this->base_price - (($this->base_price * $price->number)/100), 2),
                        'discount' => $price->number . '%',
                        'type' => 'percent',
                        'condition' => $price->condition
                    ];
                } else {
                    $return[] = [
                        'price' => round($this->base_price - $price->number, 2),
                        'discount' => $price->number . '₽',
                        'type' => 'number',
                        'condition' => $price->condition
                    ];
                }
            }
        }

        return $return;
    }


    public function favoriteForUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_favorite_products');
    }
}
