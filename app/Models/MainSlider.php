<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/**
 * Class MainSlider
 *
 * @property int $id
 * @property string $header
 * @property string|null $subheader
 * @property string $image
 * @property string|null $link
 * @property int|null $promo_block_id
 * @package App\Models
 * @property string|null $image_mobile
 * @property-read MainPromoBlock|null $promoBlock
 * @method static \Illuminate\Database\Eloquent\Builder|MainSlider newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MainSlider newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MainSlider query()
 * @method static \Illuminate\Database\Eloquent\Builder|MainSlider whereHeader($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MainSlider whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MainSlider whereImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MainSlider whereImageMobile($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MainSlider whereLink($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MainSlider wherePromoBlockId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MainSlider whereSubheader($value)
 * @mixin Eloquent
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


    public function getImageAttribute($value): string
    {
        return Storage::url($value);
    }


    public function getImageMobileAttribute($value): string
    {
        return Storage::url($value);
    }
}
