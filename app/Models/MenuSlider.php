<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class MenuSlider
 *
 * @property int $id
 * @property string $header
 * @property string|null $subheader
 * @property string $image
 * @property string|null $link
 * @property int|null $promo_block_id
 *
 * @package App\Models
 */

class MenuSlider extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $casts = [
        'promo_block_id' => 'int'
    ];

    protected $fillable = [
        'header',
        'subheader',
        'image',
        'link',
        'promo_block_id'
    ];

    public function promoBlock(): BelongsTo
    {
        return $this->BelongsTo(MenuPromoBlock::class);
    }
}
