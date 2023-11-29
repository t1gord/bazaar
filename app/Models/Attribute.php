<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;


/**
 * Class Attribute
 *
 * @property int $id
 * @property string $name
 * @property string|null $value
 * @property bool $filterable
 * @property bool $active
 * @property Product $products
 * @property ProductsPrice $products_prices
 * @package App\Models
 * @property-read \App\Models\AttributeFilterType|null $filterType
 * @property-read int|null $products_count
 * @method static \Database\Factories\AttributeFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Attribute newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Attribute newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Attribute query()
 * @method static \Illuminate\Database\Eloquent\Builder|Attribute whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Attribute whereFilterable($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Attribute whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Attribute whereName($value)
 * @property string|null $mysklad_uuid
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AttributeValue> $values
 * @property-read int|null $values_count
 * @method static \Illuminate\Database\Eloquent\Builder|Attribute whereMyskladUuid($value)
 * @property string|null $filter_type
 * @property-read \Kalnoy\Nestedset\Collection<int, \App\Models\Category> $categories
 * @property-read int|null $categories_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ProductAttribute> $productAttributes
 * @property-read int|null $product_attributes_count
 * @method static \Illuminate\Database\Eloquent\Builder|Attribute whereFilterType($value)
 * @mixin \Eloquent
 */

class Attribute extends Model
{
    use HasFactory;

    protected $table = 'attributes_attributes';
    public $timestamps = false;

    protected $casts = [
        'filterable' => 'bool',
        'active' => 'bool'
    ];

    protected $fillable = [
        'name',
        'filterable',
        'active',
        'mysklad_uuid',
    ];


    /**
     * Получить продукты для аттрибута
     * @return BelongsToMany
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_attributes', 'attribute_id', 'product_id');
    }


    /**
     * @return HasOne
     */
    public function filterType(): HasOne
    {
        return $this->hasOne(AttributeFilterType::class);
    }


    /**
     * @return BelongsToMany
     */
    public function values(): BelongsToMany
    {
        return $this->belongsToMany(AttributeValue::class, 'product_attributes', 'value_id', 'attribute_id');
    }


    /**
     * @return BelongsToMany
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'category_attributes', 'attribute_id', 'category_id')
            ->where('attributes_attributes.active', true);
    }


    /**
     * @return HasMany
     */
    public function productAttributes(): HasMany
    {
        return $this->hasMany(ProductAttribute::class);
    }


    /**
     * @return bool|null
     */
    public function delete(): ?bool
    {
        $this->productAttributes()->delete();

        return parent::delete();
    }
}
