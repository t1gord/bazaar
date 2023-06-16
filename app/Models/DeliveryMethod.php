<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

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
