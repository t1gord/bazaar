<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Delivery
 *
 * @property string $name
 * @property int $id
 * @property string|null $logo
 * @property string $type
 * @property-read string $title
 * @property-read string $value
 * @method static \Illuminate\Database\Eloquent\Builder|Delivery newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Delivery newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Delivery query()
 * @method static \Illuminate\Database\Eloquent\Builder|Delivery whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Delivery whereLogo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Delivery whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Delivery whereType($value)
 * @mixin \Eloquent
 */

class Delivery extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $guarded = [];

    protected $appends = [
        'value',
        'title'
    ];

    protected $hidden = ['name'];


    /**
     * Get full path of image
     * TODO: calculate value, or remove formation of this property to other place
     */
    public function getValueAttribute(): string
    {
        return "2-3 дня, от 200 ₽";
    }

    public function getTitleAttribute(): string
    {
        return $this->name;
    }
}
