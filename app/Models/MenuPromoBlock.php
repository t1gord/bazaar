<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class MenuPromoBlock
 *
 * @property int $id
 * @property string $title
 *
 * @package App\Models
 */

class MenuPromoBlock extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'title',
        'active'
    ];

    public function sliders(): HasMany
    {
        return $this->HasMany(MenuSlider::class, 'promo_block_id');
    }
}
