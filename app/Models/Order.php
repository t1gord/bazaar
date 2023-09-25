<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class Attribute
 *
 * @property int $cart_id
 * @property int $user_id
 * @property int $status_id
 * @property int $payment_method_id
 * @property int $delivery_method_id
 * @property int $id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property-read Collection<int, \App\Models\Cart> $carts
 * @property-read int|null $carts_count
 * @property-read \App\Models\DeliveryMethod|null $deliveryMethod
 * @property-read \App\Models\PaymentMethod|null $paymentMethod
 * @property-read \App\Models\OrderStatus|null $status
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder|Order newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Order newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Order query()
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereCartId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereDeliveryMethodId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order wherePaymentMethodId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereStatusId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereUserId($value)
 * @property string|null $inner_id
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereInnerId($value)
 * @property string|null $delivery_date
 * @property-read mixed $total_sum
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereDeliveryDate($value)
 * @mixin \Eloquent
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

    public function getTotalSumAttribute()
    {
        $discountSum = $baseSum = $discountPriceSum = 0;
        $carts = $this->carts;

        if ($carts) {
            foreach ($carts as $cart) {
                $quantity = $cart->quantity;

                $product = $cart->product()->with(['salePrice', 'discountPrices'])->first();


                $basePrice = $product->base_price; // базовая

                $baseSum += $basePrice * $quantity; // сумма базовых цен

                $salePrice = optional($product->salePrice)->discount; // распродажная

                if ($salePrice) {
                    $basePrice = $salePrice;
                }

                $discountPrices = $product->discountPrices; // скидки за объем
                $currentPrice = 0;
                if ($discountPrices) {
                    foreach ($discountPrices as $discountPrice) {
                        // если количество удовлетворяет условию
                        if ($quantity >= $discountPrice->condition) {
                            $currentPrice = ($discountPrice->percents) ? $basePrice - (($basePrice / 100) * $discountPrice->discount) : $basePrice - $discountPrice->discount;
                            $discountSum = ($discountPrice->percents) ? (($basePrice / 100) * $discountPrice->discount) : $discountPrice->discount;
                        }
                    }
                }

                $discountPriceSum += (($discountSum !== 0) ? $currentPrice : $basePrice) * $quantity; // сумма цен со скидками
                $discountSum += (($discountSum !== 0) ? $discountSum : $basePrice - $salePrice) * $quantity; // сумма скидок
            }

            $return = new \stdClass();
            $return->basePrice = $baseSum . ' ' . config('constants.currency');

            if ($discountPriceSum)
                $return->discountPrice = $discountPriceSum . ' ' . config('constants.currency');

            if ($discountSum)
                $return->discount = $discountSum . ' ' . config('constants.currency');

            return $return;
        }
    }


    public function products(): Collection|array
    {
        return Product::whereHas('orderedCarts', function ($query) {
           $query->where('cart_id', $this->cart_id);
        })->get();
    }
}
