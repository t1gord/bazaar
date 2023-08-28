<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Warehouse
 *
 * @property int $id
 * @property string $name
 * @property string|null $address
 * @property string $mysklad_uuid
 * @method static \Illuminate\Database\Eloquent\Builder|Warehouse newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Warehouse newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Warehouse query()
 * @method static \Illuminate\Database\Eloquent\Builder|Warehouse whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Warehouse whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Warehouse whereMyskladUuid($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Warehouse whereName($value)
 * @mixin \Eloquent
 */
class Warehouse extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $guarded = [];

}
