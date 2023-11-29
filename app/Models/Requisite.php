<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Requisite
 *
 * @property int $id
 * @property string $name
 * @property string $legal_address
 * @property string $actual_address_one
 * @property string $actual_address_two
 * @property string $inn
 * @property string $ogrn
 * @property string $rs
 * @property string $bank
 * @property string $bik
 * @property string $ks
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Requisite newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Requisite newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Requisite query()
 * @method static \Illuminate\Database\Eloquent\Builder|Requisite whereActualAddressOne($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Requisite whereActualAddressTwo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Requisite whereBank($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Requisite whereBik($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Requisite whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Requisite whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Requisite whereInn($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Requisite whereKs($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Requisite whereLegalAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Requisite whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Requisite whereOgrn($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Requisite whereRs($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Requisite whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Requisite extends Model
{
    use HasFactory;

    protected $hidden = ['created_at', 'updated_at'];

    protected $guarded = [];
}
