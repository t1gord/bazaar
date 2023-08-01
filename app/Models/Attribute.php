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
 *
 * @property Product $products
 * @property ProductsPrice $products_prices
 *
 * @package App\Models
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
    ];

    /**
     * Получить продукты для аттрибута
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_attributes');
    }


    public function filterType()
    {
        return $this->hasOne(AttributeFilterType::class);
    }
}
