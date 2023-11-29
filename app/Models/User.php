<?php

namespace App\Models;

use Carbon\Carbon;
use Eloquent;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Class User
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $last_name
 * @property string|null $surname
 * @property string|null $phone_number
 * @package App\Models
 * @property string $type
 * @property string|null $deleted_at
 * @property-read Collection<int, DeliveryMethod> $deliveryMethods
 * @property-read int|null $delivery_methods_count
 * @property-read Collection<int, Order> $orders
 * @property-read int|null $orders_count
 * @property-read Collection<int, UserProperty> $properties
 * @property-read int|null $properties_count
 * @property-read Collection<int, Subscription> $subscriptions
 * @property-read int|null $subscriptions_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User query()
 * @method static \Illuminate\Database\Eloquent\Builder|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereLastName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePhoneNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereSurname($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereUpdatedAt($value)
 * @property-read Collection<int, Product> $favorite
 * @property-read int|null $favorite_count
 * @property-read Collection<int, Media> $avatar
 * @property-read int|null $avatar_count
 * @property-read Collection<int, Cart> $carts
 * @property-read int|null $carts_count
 * @property-read Collection<int, UserNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read Collection<int, UserNotification> $readNotifications
 * @property-read int|null $read_notifications_count
 * @method static \Illuminate\Database\Eloquent\Builder|User onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|User withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|User withoutTrashed()
 * @property string|null $moysklad_id
 * @property-read Collection<int, \App\Models\Cart> $orderedCarts
 * @property-read int|null $ordered_carts_count
 * @method static \Illuminate\Database\Eloquent\Builder|User whereMoyskladId($value)
 * @property string|null $email_verification_code
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmailVerificationCode($value)
 * @property-read Collection<int, \App\Models\UsersJwtToken> $jwtTokens
 * @property-read int|null $jwt_tokens_count
 * @mixin Eloquent
 */
class User extends Authenticatable
{
    use HasFactory, SoftDeletes;

    protected $table = 'users';

    protected $casts = [
        'email_verified_at' => 'datetime'
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    protected $fillable = [
        'name',
        'email',
        'email_verified_at',
        'password',
        'remember_token',
        'last_name',
        'surname',
        'phone_number',
        'type'
    ];


    /**
     * @return HasMany
     */
    public function carts(): HasMany
    {
        return $this->hasMany(Cart::class)->where('ordered', false);
    }


    /**
     * @return HasMany
     */
    public function orderedCarts(): HasMany
    {
        return $this->hasMany(Cart::class)->where('ordered', true);
    }


    /**
     * @return HasMany
     */
    public function orders(): HasMany
    {
        return $this->HasMany(Order::class);
    }


    /**
     * @return HasMany
     */
    public function properties(): HasMany
    {
        return $this->HasMany(UserProperty::class);
    }


    /**
     * Активные подписки пользователя
     * @return BelongsToMany
     */
    public function subscriptions(): BelongsToMany
    {
        return $this->BelongsToMany(Subscription::class);
    }


    /**
     * @return HasMany
     */
    public function deliveryMethods(): HasMany
    {
        return $this->HasMany(DeliveryMethod::class);
    }


    /**
     * @return BelongsToMany
     */
    public function favorite(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'user_favorite_products');
    }


    /**
     * @return BelongsToMany
     */
    public function avatar(): BelongsToMany
    {
        return $this->belongsToMany(Media::class, 'user_media');
    }


    /**
     * @return HasMany
     */
    public function notifications(): HasMany
    {
        return $this->hasMany(UserNotification::class);
    }


    /**
     * @return int
     */
    public function countNoReadNotifications(): int
    {
        return $this->notifications()
            ->doesntHave('readByUsers')
            ->union(
                UserNotification::where('for_all', true)
                    ->whereDoesntHave('readByUsers', function ($query) {
                        $query->where('user_id', $this->id);
                    })
                    ->where('created_at', '>',  $this->created_at)
            )
            ->count();
    }


    /**
     * @return BelongsToMany
     */
    public function readNotifications(): BelongsToMany
    {
        return $this->belongsToMany(UserNotification::class, 'user_read_notifications');
    }


    /**
     * @return HasMany
     */
    public function jwtTokens(): HasMany
    {
        return $this->hasMany(UsersJwtToken::class);
    }
}
