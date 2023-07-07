<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class MainPromoBlock
 *
 * @property int $id
 * @property string $title
 *
 * @package App\Models
 */

class MainPromoBlock extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'title',
        'active'
    ];

    public function sliders(): HasMany
    {
        return $this->hasMany(MainSlider::class, 'promo_block_id');
    }
}
