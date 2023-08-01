<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AttributeFilterType
 *
 * @property int $id
 * @property string $type
 * @property int $attribute_id
 *
 * @package App\Models
 */

class AttributeFilterType extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $guarded = [];


}
