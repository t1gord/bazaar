<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\ConditionReturn
 *
 * @property int $id
 * @property string|null $first
 * @property string|null $second
 * @property string|null $link
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|ConditionReturn newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ConditionReturn newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ConditionReturn query()
 * @method static \Illuminate\Database\Eloquent\Builder|ConditionReturn whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ConditionReturn whereFirst($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ConditionReturn whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ConditionReturn whereLink($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ConditionReturn whereSecond($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ConditionReturn whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class ConditionReturn extends Model
{
    use HasFactory;

    protected $hidden = ['created_at', 'updated_at'];

    protected $fillable = [];
}
