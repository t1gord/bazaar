<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Class Attribute
 *
 * @property int $id
 * @property int $user_id
 * @property int $delivery_id
 * @property string $city
 * @property string $street
 * @property string $house
 * @property string $flat
 * @property string $comment
 * @property string $user_name
 * @property string|null $user_phone
 * @property string|null $user_email
 * @property string|null $user_inn
 * @property string|null $issuing_point_id
 * @property-read Delivery|null $delivery
 * @method static \Illuminate\Database\Eloquent\Builder|DeliveryMethod newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|DeliveryMethod newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|DeliveryMethod query()
 * @method static \Illuminate\Database\Eloquent\Builder|DeliveryMethod whereCity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DeliveryMethod whereComment($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DeliveryMethod whereDeliveryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DeliveryMethod whereFlat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DeliveryMethod whereHouse($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DeliveryMethod whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DeliveryMethod whereIssuingPointId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DeliveryMethod whereStreet($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DeliveryMethod whereUserEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DeliveryMethod whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DeliveryMethod whereUserInn($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DeliveryMethod whereUserName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DeliveryMethod whereUserPhone($value)
 * @property string|null $type
 * @property bool|null $default
 * @method static \Illuminate\Database\Eloquent\Builder|DeliveryMethod whereDefault($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DeliveryMethod whereType($value)
 * @property string|null $postal_code
 * @method static \Illuminate\Database\Eloquent\Builder|DeliveryMethod wherePostalCode($value)
 * @mixin Eloquent
 */

class DeliveryMethod extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $guarded = ['id'];


    /**
     * @return HasOne
     */
    public function delivery(): HasOne
    {
        return $this->HasOne(Delivery::class, 'id', 'delivery_id');
    }
}
