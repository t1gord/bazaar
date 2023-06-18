<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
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
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $mysklad_uuid
 *
 * @property Product $products
 * @property ProductsAttribute $product_id
 * @property ProductsPrice $products_prices
 *
 * @package App\Models
 */

class Attribute extends Model
{
    use HasFactory;

    protected $table = 'attributes_attributes';

    protected $casts = [
        'filterable' => 'bool',
        'active' => 'bool'
    ];

    protected $fillable = [
        'name',
        'value',
        'filterable',
        'active',
        'mysklad_uuid'
    ];

    /**
     * Получить продукты для аттрибута
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'products_attributes');
    }

    public function product_id(): hasOne
    {
        return $this->hasOne(ProductsAttribute::class, 'attribute_id');
    }

    public function products_prices(): hasMany
    {
        return $this->hasMany(ProductsPrice::class, 'attribute_id');
    }
}
