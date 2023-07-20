<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Class Attribute
 *
 * @property int $cart_id
 * @property int $product_id
 * @property int $quantity
 * @property int $user_id
 * @property bool $ordered
 */

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'cart_id',
        'product_id',
        'quantity',
        'user_id',
        'ordered',
    ];


    public function order(): BelongsTo
    {
        return $this->BelongsTo(Order::class);
    }

    public function product(): HasOne
    {
        return $this->HasOne(Product::class, 'id', 'product_id');
    }
}
