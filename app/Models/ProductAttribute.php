<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Class ProductAttribute
 *
 * @property int $product_id
 * @property int $attribute_id
 * @property int $value_id
 * @property Product $product
 * @property Attribute $attribute
 * @package App\Models
 * @property int $id
 * @property-read \App\Models\AttributeValue|null $attributeValue
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Product> $products
 * @property-read int|null $products_count
 * @method static \Illuminate\Database\Eloquent\Builder|ProductAttribute newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductAttribute newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductAttribute query()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductAttribute whereAttributeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductAttribute whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductAttribute whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductAttribute whereValueId($value)
 * @property-read mixed $attribute_name_display
 * @property-read mixed $attribute_value_display
 * @mixin \Eloquent
 */

class ProductAttribute extends Model
{
    use HasFactory;

    protected $table = 'product_attributes';
    public $timestamps = false;

    protected $casts = [
        'product_id' => 'int',
        'attribute_id' => 'int',
        'value_id' => 'int'
    ];

    protected $fillable = [
        'product_id',
        'attribute_id',
        'value_id',
    ];


    /**
     * @return HasOne
     */
    public function attribute(): HasOne
    {
        return $this->hasOne(Attribute::class, 'id', 'attribute_id');
    }


    /**
     * @return HasOne
     */
    public function attributeValue(): HasOne
    {
        return $this->hasOne(AttributeValue::class, 'id', 'value_id');
    }


    /**
     * @return HasMany
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'id', 'product_id');
    }


    /**
     * @return string|null
     */
    public function getAttributeNameDisplayAttribute(): ?string
    {
        return optional($this->attribute)->name;
    }


    /**
     * @return string|null
     */
     public function getAttributeValueDisplayAttribute(): ?string
     {
        return optional($this->attributeValue)->value;
    }
}
