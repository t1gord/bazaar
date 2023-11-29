<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use stdClass;

/**
 * Class Attribute
 *
 * @property int $cart_id
 * @property int $user_id
 * @property int $status_id
 * @property int $payment_method_id
 * @property int $delivery_method_id
 * @property int $id
 * @property string $uuid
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
 * @property-read Collection<int, \App\Models\UserNotification> $userNotifications
 * @property-read int|null $user_notifications_count
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereUuid($value)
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
        'uuid'
    ];


    /**
     * Записи в корзине, привязанные к заказу
     * @return HasMany
     */
    public function carts(): HasMany
    {
        return $this->HasMany(Cart::class, 'cart_id', 'cart_id');
    }


    /**
     * Пользователь к которому относится заказ
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->BelongsTo(User::class);
    }


    /**
     * Статус заказа
     * @return BelongsTo
     */
    public function status(): BelongsTo
    {
        return $this->BelongsTo(OrderStatus::class, 'status_id', 'id');
    }


    /**
     * Способ оплаты заказа
     * @return BelongsTo
     */
    public function paymentMethod(): BelongsTo
    {
        return $this->BelongsTo(PaymentMethod::class, 'payment_method_id', 'id');
    }


    /**
     * Способ получения заказа
     * @return BelongsTo
     */
    public function deliveryMethod(): BelongsTo
    {
        return $this->BelongsTo(DeliveryMethod::class, 'delivery_method_id', 'id');
    }


    /**
     * Установка атрибута total_sum для вывода суммы заказа
     * @return stdClass|void
     */
    public function getTotalSumAttribute()
    {
        $carts = $this->carts;

        if ($carts) {
            $discountSum = $baseSum = $discountPriceSum = 0;

            foreach ($carts as $cart) {

                $quantity = $cart->quantity;

                $product = $cart->product()->with(['salePrice', 'discountPrices'])->first();

                if ($product !== null) {

                    $basePrice = optional($product)->base_price; // базовая цена

                    $currentPrice = $basePrice; // текущая цена

                    $baseSum += $basePrice * $quantity; // добавляем в сумму базовых цен

                    // распродажная
                    $salePrice = optional($product->salePrice)->discount;

                    if ($salePrice) {
                        $currentPrice = $salePrice;
                    }


                    // скидки за объем
                    $discountPrices = $product->discountPrices;

                    if ($discountPrices->isEmpty())
                        $discountPrices = $product->categories()->first()->discounts;


                    $discountValue = 0;
                    if (!$discountPrices->isEmpty()) {
                        $discountPrices = $discountPrices->sortByDesc('condition');

                        foreach ($discountPrices as $discountPrice) {
                            // если количество удовлетворяет условию
                            if ($quantity >= $discountPrice->condition) {
                                $discountValue = ($discountPrice->percents) ? (($currentPrice / 100) * $discountPrice->discount) : $discountPrice->discount;
                                $currentPrice = ($discountPrice->percents) ? $currentPrice - (($currentPrice / 100) * $discountPrice->discount) : $currentPrice - $discountPrice->discount;
                                break;
                            }
                        }
                    }

                    // суммарная цена со скидками
                    $discountPriceSum += $currentPrice * $quantity;

                    // сумма скидок
                    $discountSum += $discountValue * $quantity;
                }
            }

            $return = new stdClass();
            $return->basePrice = $baseSum . ' ' . config('constants.currency');

            if ($discountPriceSum and $discountPriceSum !== $baseSum) {
                $return->discountPrice = $discountPriceSum . ' ' . config('constants.currency');
                $return->discount = $discountSum . ' ' . config('constants.currency');
            }

            return $return;
        }
    }


    /**
     * @return Collection|array
     */
    public function products(): Collection|array
    {
        return Product::whereHas('orderedCarts', function ($query) {
            $query->where('cart_id', $this->cart_id);
        })->with('orderedCarts', function ($q) {
            $q->where('cart_id', $this->cart_id);
        })->get();
    }


    /**
     * @return HasMany
     */
    public function userNotifications(): HasMany
    {
        return $this->hasMany(UserNotification::class);
    }


    /**
     * @return bool|null
     */
    public function delete(): ?bool
    {
        $this->userNotifications()->delete();

        return parent::delete();
    }
}
