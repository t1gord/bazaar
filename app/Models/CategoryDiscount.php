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
