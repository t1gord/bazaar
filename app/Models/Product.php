<?php

namespace App\Models;

use App\Enums\AttributeEnum;
use App\Helpers\Constants\CoreValue;
use Carbon\Carbon;
use Eloquent;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphOne;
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
 * @property ProductsPrice $optPrice
 * @property ProductsPrice $discountPrices
 * @package App\Models
 * @property-read int|null $attributes_count
 * @property-read int|null $categories_count
 * @property-read int|null $categories_id_count
 * @property-read int|null $discount_prices_count
 * @property-read Collection<int, User> $favoriteForUsers
 * @property-read int|null $favorite_for_users_count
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
 * @property-read Collection<int, ProductAttribute> $activeAttributes
 * @property-read int|null $active_attributes_count
 * @property-read ProductAttribute|null $isSale
 * @property-read ProductsPrice|null $salePrice
 * @property-read Collection<int, ProductWarehouse> $warehouses
 * @property-read int|null $warehouses_count
 * @property-read Url|null $url
 * @property bool $active
 * @property-read ProductAttribute|null $color
 * @property mixed $is_sale
 * @property mixed $sale_price_value
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereActive($value)
 * @property-read Collection<int, Cart> $orderedCarts
 * @property-read int|null $ordered_carts_count
 * @property-read string|null $article
 * @property-read mixed $new
 * @property-read \App\Models\ProductAttribute|null $isHit
 * @property-read \App\Models\ProductAttribute|null $isNew
 * @property-read Collection<int, \App\Models\ProductAttribute> $productAttributes
 * @property-read int|null $product_attributes_count
 * @property-read Collection<int, \App\Models\ProductsPrice> $prices
 * @property-read int|null $prices_count
 * @mixin Eloquent
 */
class Product extends Model
{
    use HasFactory;
    use Searchable;

    public int $quantity;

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
        'mysklad_uuid',
        'active'
    ];

    protected $appends = [
        'volume_discount_prices',
        'isSale'
    ];

    protected $attributes = [
        'base_price' => 0.00,
    ];

    
    /**
     * @return string
     */
    public function searchableAs(): string
    {
        return 'product_index';
    }


    /**
     * @return array
     */
    public function toSearchableArray(): array
    {
        $array = $this->only(['id', 'name', 'description', 'base_price', 'seo_url']) ;

        $array['isSale'] = $this->isSale()->get('attribute_id')->implode('attribute_id', ',');

        return $array;
    }


    /**
     * Отношение с моделью ProductsMedia. Получить id медиа-файлов привязанных к товару
     * @return HasMany
     */
    public function media(): HasMany
    {
        return $this->hasMany(ProductsMedia::class);
    }


    /**
     * Изображения товара
     * @return BelongsToMany
     */
    public function images(): BelongsToMany
    {
        return $this->belongsToMany(Media::class, 'products_media');
    }


    /**
     * Категории, к которым принадлежит товар
     * @return BelongsToMany
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'products_categories');
    }


    /**
     * @return BelongsToMany
     */
    public function attributes(): BelongsToMany
    {
        return $this->belongsToMany(Attribute::class, 'product_attributes');
    }


    /**
     * Атрибуты товара
     * @return HasMany
     */
    public function productAttributes(): HasMany
    {
        return $this->hasMany(ProductAttribute::class, 'product_id', 'id');
    }


    /**
     * Атрибуты товара для показа на странице
     * @return HasMany
     */
    public function activeAttributes(): HasMany
    {
        return $this->hasMany(ProductAttribute::class)
            ->whereIn('attribute_id', Attribute::where('active', true)->pluck('id'));
    }


    /**
     * Цвет товара
     * @return HasOne
     */
    public function color(): HasOne
    {
        return $this->hasOne(ProductAttribute::class)
            ->where('attribute_id', Attribute::query()
                ->where('id', AttributeEnum::COLOR->id())
                ->pluck('id')
            )
            ->with('attributeValue');
    }


    /**
     * Установить значение атрибута color. Получаем значение свойства Цвет
     * @return string|null
     */
    public function getColorAttribute(): ?string
    {
        return $this->color()->first()?->attributeValue?->value;
    }


    /**
     * Установить значение атрибута article. Получаем значение свойства Артикул
     * @return string|null
     */
    public function getArticleAttribute(): ?string
    {
        $attribute = ProductAttribute::where('product_id', $this->id)
            ->where('attribute_id', Attribute::where('name', 'Артикул')
                ->where('active', true)
                ->pluck('id')
                ->first()
            )
            ->with('attributeValue')
            ->first();

        return $attribute?->attributeValue->value;

    }


    /**
     * @return HasMany
     */
    public function categories_id(): HasMany
    {
        return $this->HasMany(ProductsCategory::class, 'product_id');
    }


    /**
     * @return HasMany
     */
    public function prices(): hasMany
    {
        return $this->hasMany(ProductsPrice::class, 'product_id');
    }


    /**
     * @return HasMany
     */
    public function discountPrices(): hasMany
    {
        return $this->hasMany(ProductsPrice::class, 'product_id')->whereNotNull(['discount', 'condition']);
    }


    /**
     * @return HasOne
     */
    public function optPrice(): hasOne
    {
        return $this->hasOne(ProductsPrice::class, 'product_id')->whereNull('discount');
    }


    /**
     * @return HasOne
     */
    public function salePrice(): hasOne
    {
        return $this->hasOne(ProductsPrice::class, 'product_id')->whereNotNull('discount')->whereNull('condition');
    }


    /**
     * @return string|null
     */
    public function getIsSaleAttribute(): ?string
    {
        $attribute = $this->productAttributes()->where('attribute_id', AttributeEnum::SALE->id())->first();

        if (!$attribute) {
            return null;
        }

        return optional(AttributeValue::find($attribute->value_id))->value;
    }


    /**
     * @param $value
     * @return void
     */
    public function setIsSaleAttribute($value): void
    {
        if (!$this->exists) {
            $this->save();
        }

        $attribute = $this->productAttributes()->where('attribute_id', AttributeEnum::SALE->id())->first();

        if ($value === CoreValue::Yes) {
            $attributeValue = AttributeValue::firstOrCreate(['value' => CoreValue::Yes]);

            if (!$attribute) {
                $this->productAttributes()->create([
                    'attribute_id' => AttributeEnum::SALE->id(),
                    'value_id' => $attributeValue->id
                ]);
            } else {
                $attribute->update(['value_id' => $attributeValue->id]);
            }
        } elseif ($attribute) {
            $attribute->delete();
        }
    }


    /**
     * @return HasOne
     */
    public function isSale(): hasOne
    {
        return $this->hasOne(ProductAttribute::class)
            ->where('attribute_id', Attribute::where('id', AttributeEnum::SALE->id())->pluck('id'));
    }


    /**
     * @return HasOne
     */
    public function isNew(): hasOne
    {
        return $this->hasOne(ProductAttribute::class)
            ->where('attribute_id', Attribute::where('id', AttributeEnum::NEW->id())->pluck('id'));
    }


    /**
     * @return bool
     */
    public function getNewAttribute(): bool
    {
        return $this->isNew()->first() !== null;
    }


    /**
     * @return HasOne
     */
    public function isHit(): hasOne
    {
        return $this->hasOne(ProductAttribute::class)
            ->where('attribute_id', Attribute::where('id', AttributeEnum::HIT->id())->pluck('id'));
    }


    /**
     * Получить url товара.
     */
    public function url(): MorphOne
    {
        return $this->morphOne(Url::class, 'urlable');
    }


    /**
     * Set discount prices field
     */
    public function getVolumeDiscountPricesAttribute(): array
    {
        $return = [];

        $discountPrices = $this->discountPrices()->get();

        if ($discountPrices->isEmpty()) {
            $discountPrices = $this->categories()->first()?->discounts;

            if (!$discountPrices) {
                return $return;
            }
        }

        if (!$discountPrices->isEmpty()) {
            foreach ($discountPrices as $price) {
                if ($price->percents) {
                    $return[] = [
                        'price' => round($this->base_price - (($this->base_price * $price->discount) / 100), 2),
                        'discount' => round($price->discount) . '%',
                        'type' => 'percent',
                        'condition' => $price->condition
                    ];
                } else {
                    $return[] = [
                        'price' => round($this->base_price - $price->discount, 2),
                        'discount' => $price->discount . ' ₽',
                        'type' => 'number',
                        'condition' => $price->condition
                    ];
                }
            }
        }

        return $return;
    }


    /**
     * @return BelongsToMany
     */
    public function favoriteForUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_favorite_products');
    }


    /**
     * @return HasMany
     */
    public function orderedCarts(): HasMany
    {
        return $this->hasMany(Cart::class)->where('ordered', true);
    }


    /**
     * @return Model|null
     */
    public function cartQuantity(): ?Model
    {
        return $this->orderedCarts()->where('cart_id', $this->id)->first();
    }


    /**
     * @return bool|null
     */
    public function delete(): ?bool
    {
        $this->media()->delete();
        $this->attributes()->detach();
        $this->categories_id()->delete();
        $this->prices()->delete();
        $this->favoriteForUsers()->detach();
        $this->url()->delete();

        return parent::delete();
    }
}
