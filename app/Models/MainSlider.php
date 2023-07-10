<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class MainSlider
 *
 * @property int $id
 * @property string $header
 * @property string|null $subheader
 * @property string $image
 * @property string image_mobile
 * @property string|null $link
 * @property int|null $promo_block_id
 *
 * @package App\Models
 */
class MainSlider extends Model
{
    public $timestamps = false;

    protected $casts = [
        'promo_block_id' => 'int'
    ];

    protected $fillable = [
        'header',
        'subheader',
        'image',
        'image_mobile',
        'link',
        'promo_block_id'
    ];

    public function promoBlock(): BelongsTo
    {
        return $this->BelongsTo(MainPromoBlock::class);
    }
}
