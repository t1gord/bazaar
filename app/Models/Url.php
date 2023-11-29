<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * App\Models\Url
 *
 * @property int $id
 * @property string $url
 * @property int $urlable_id
 * @property string $urlable_type
 * @property-read Model|\Eloquent $urlable
 * @method static \Illuminate\Database\Eloquent\Builder|Url newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Url newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Url query()
 * @method static \Illuminate\Database\Eloquent\Builder|Url whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Url whereUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Url whereUrlableId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Url whereUrlableType($value)
 * @mixin \Eloquent
 */
class Url extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $guarded = [];


    /**
     * Получить родительскую модель, к которой относится url.
     * @return MorphTo
     */
    public function urlable(): MorphTo
    {
        return $this->morphTo();
    }
}
