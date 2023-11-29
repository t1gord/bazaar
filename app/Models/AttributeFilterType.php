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
 * @package App\Models
 * @method static \Illuminate\Database\Eloquent\Builder|AttributeFilterType newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AttributeFilterType newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AttributeFilterType query()
 * @method static \Illuminate\Database\Eloquent\Builder|AttributeFilterType whereAttributeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AttributeFilterType whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AttributeFilterType whereType($value)
 * @mixin \Eloquent
 */

class AttributeFilterType extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $guarded = [];
    
}
