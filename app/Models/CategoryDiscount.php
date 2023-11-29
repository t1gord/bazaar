<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class CategoryDiscount
 *
 * @property int $id
 * @property int $category_id
 * @property float|null $discount
 * @property bool|null $percents
 * @property int|null $condition
 * @property CategoryDiscount $categoryDiscount
 * @package App\Models
 * @method static \Illuminate\Database\Eloquent\Builder|CategoryDiscount newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CategoryDiscount newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CategoryDiscount query()
 * @method static \Illuminate\Database\Eloquent\Builder|CategoryDiscount whereCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CategoryDiscount whereCondition($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CategoryDiscount whereDiscount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CategoryDiscount whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CategoryDiscount wherePercents($value)
 * @mixin \Eloquent
 */

class CategoryDiscount extends Model
{
    use HasFactory;
    
    public $timestamps = false;

    protected $table = 'category_discounts';

    protected $fillable = [
        'category_id',
        'discount',
        'percents',
        'condition'
    ];
}
