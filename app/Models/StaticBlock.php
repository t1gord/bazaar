<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\StaticBlock
 *
 * @property int $id
 * @property string $title
 * @property string $data
 * @property string $code
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|StaticBlock newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|StaticBlock newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|StaticBlock query()
 * @method static \Illuminate\Database\Eloquent\Builder|StaticBlock whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StaticBlock whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StaticBlock whereData($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StaticBlock whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StaticBlock whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StaticBlock whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class StaticBlock extends Model
{
    use HasFactory;
    
    protected $guarded = [];
}
