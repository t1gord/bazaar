<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $guarded = [];

    protected $appends = ['value'];


    /**
     * Get full path of image
     * TODO: calculate value, or remove formation of this property to other place
     */
    public function getValueAttribute(): string
    {
        return "[дата] - [цена]";
    }
}
