<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Colors
 *
 * @property int $id
 * @property int|null $parent_id
 * @property string $name
 * @property string|null $icon
 * @property string $hex
 * @property int $active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Colors newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Colors newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Colors query()
 * @method static \Illuminate\Database\Eloquent\Builder|Colors whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Colors whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Colors whereHex($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Colors whereIcon($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Colors whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Colors whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Colors whereParentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Colors whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Colors extends Model
{
    use HasFactory;

    protected $hidden = [
        'parent_id',
        'icon',
        'active',
        'created_at',
        'updated_at',
    ];
}
