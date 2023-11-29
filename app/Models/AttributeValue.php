<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Class AttributeValue
 *
 * @property int $id
 * @property string $value
 * @package App\Models
 * @method static \Database\Factories\AttributeValueFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|AttributeValue newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AttributeValue newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AttributeValue query()
 * @method static \Illuminate\Database\Eloquent\Builder|AttributeValue whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AttributeValue whereValue($value)
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Attribute> $filterAttributes
 * @property-read int|null $filter_attributes_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Product> $products
 * @property-read int|null $products_count
 * @mixin \Eloquent
 */

class AttributeValue extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'value',
    ];


    /**
     * @return BelongsToMany
     */
    public function filterAttributes(): BelongsToMany
    {
        return $this->belongsToMany(Attribute::class, 'product_attributes', 'value_id', 'attribute_id')
            ->where('filterable', true);
    }


    /**
     * @return BelongsToMany
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_attributes', 'value_id', 'product_id');
    }
}
