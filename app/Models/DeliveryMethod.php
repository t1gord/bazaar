<?php

namespace App\Models;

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
 */

class DeliveryMethod extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $guarded = [];


    public function delivery(): HasOne
    {
        return $this->HasOne(Delivery::class, 'id', 'delivery_id');
    }
}
