<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * App\Models\Delivery
 *
 * @property string $name
 * @property string $info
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
 * @method static \Illuminate\Database\Eloquent\Builder|Delivery whereInfo($value)
 * @property-read string|null $logo_url
 * @mixin Eloquent
 */
class Delivery extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $guarded = [];

    protected $appends = ['title'];


    /**
     * @return string
     */
    public function getTitleAttribute(): string
    {
        return $this->name;
    }


    /**
     * @return string|null
     */
    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? \Storage::url($this->logo) : null;
    }
}
