<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Class Attribute
 *
 * @property int $cart_id
 * @property int $user_id
 * @property int $status_id
 * @property int $payment_method_id
 * @property int $delivery_method_id
 */

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'cart_id',
        'user_id',
        'status_id',
        'payment_method_id',
        'delivery_method_id',
    ];


    public function carts(): HasMany
    {
        return $this->HasMany(Cart::class, 'cart_id', 'cart_id');
    }


    public function user(): BelongsTo
    {
        return $this->BelongsTo(User::class);
    }

    public function status(): BelongsTo
    {
        return $this->BelongsTo(OrderStatus::class, 'status_id', 'id');
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->BelongsTo(PaymentMethod::class, 'payment_method_id', 'id');
    }

    public function deliveryMethod(): BelongsTo
    {
        return $this->BelongsTo(DeliveryMethod::class, 'delivery_method_id', 'id');
    }
}
