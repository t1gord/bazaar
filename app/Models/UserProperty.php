<?php

namespace App\Models;

use App\Enums\UserPropertyNameEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\UserProperty
 *
 * @property int $id
 * @property string $name
 * @property string $value
 * @property int $user_id
 * @method static \Illuminate\Database\Eloquent\Builder|UserProperty newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserProperty newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserProperty query()
 * @method static \Illuminate\Database\Eloquent\Builder|UserProperty whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserProperty whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserProperty whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserProperty whereValue($value)
 * @mixin \Eloquent
 */
class UserProperty extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $guarded = [];

    protected $casts = [
        'name' => UserPropertyNameEnum::class,
    ];
}
