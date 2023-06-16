<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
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
 *
 * @package App\Models
 */
class User extends Authenticatable
{
    use HasFactory;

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
        'phone_number'
    ];


    public function orders(): HasMany
    {
        return $this->HasMany(Order::class);
    }

    public function properties(): HasMany
    {
        return $this->HasMany(UserProperty::class);
    }

    public function subscriptions(): BelongsToMany
    {
        return $this->BelongsToMany(Subscription::class);
    }

    public function deliveryMethods(): HasMany
    {
        return $this->HasMany(DeliveryMethod::class);
    }
}
