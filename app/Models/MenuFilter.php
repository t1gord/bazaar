<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\MenuFilter
 *
 * @property int $id
 * @property string $name
 * @property int|null $seo_filter_id
 * @method static \Illuminate\Database\Eloquent\Builder|MenuFilter newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MenuFilter newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MenuFilter query()
 * @method static \Illuminate\Database\Eloquent\Builder|MenuFilter whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MenuFilter whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MenuFilter whereSeoFilterId($value)
 * @mixin \Eloquent
 */
class MenuFilter extends Model
{
    use HasFactory;

    /**
     * table menu_filters:
     *
     * id (int)
     * name (char 255)
     * seo_filter_id (int, fk)
     */
}
