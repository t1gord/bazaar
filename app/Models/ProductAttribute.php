<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Class ProductAttribute
 *
 * @property int $product_id
 * @property int $attribute_id
 * @property int $value_id
 *
 * @property Product $product
 * @property Attribute $attribute
 *
 * @package App\Models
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


    public function attribute(): HasOne
    {
        return $this->hasOne(Attribute::class, 'id', 'attribute_id');
    }


    public function attributeValue(): HasOne
    {
        return $this->hasOne(AttributeValue::class, 'id', 'value_id');
    }


    public function products()
    {
        return $this->hasMany(Product::class, 'id', 'product_id');
    }
}
