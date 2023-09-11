<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;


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
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_attributes', 'attribute_id', 'product_id');
    }


    public function filterType()
    {
        return $this->hasOne(AttributeFilterType::class);
    }


    public function values()
    {
        return $this->belongsToMany(AttributeValue::class, 'product_attributes');
    }
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'category_attributes', 'attribute_id', 'category_id')
            ->where('attributes_attributes.active', true);
    }

}
