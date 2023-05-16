<?php

namespace App\Models;

use Carbon\Carbon;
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
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property ProductsAttribute $products_attribute
 * @property ProductsPrice $products_price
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
        'active'
    ];

    /**
     * Получить продукты для аттрибута
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'products_attributes');
    }

    public function products_attribute()
    {
        return $this->hasOne(ProductsAttribute::class, 'attribute_id');
    }

    public function products_price()
    {
        return $this->hasOne(ProductsPrice::class, 'attribute_id');
    }
}
