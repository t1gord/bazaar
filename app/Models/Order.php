<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Class Attribute
 *
 * @property int $cart_id
 * @property int $user_id
 */

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'cart_id',
        'user_id',
    ];


    public function carts(): HasMany
    {
        return $this->HasMany(Cart::class);
    }

    public function user(): BelongsTo
    {
        return $this->BelongsTo(User::class);
    }

    public function status(): HasOne
    {
        return $this->HasOne(OrderStatus::class, 'id', 'status_id');
    }
}
