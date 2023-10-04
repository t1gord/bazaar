<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/**
 * Class MenuSlider
 *
 * @property int $id
 * @property string $header
 * @property string|null $subheader
 * @property string $image
 * @property string|null $link
 * @property int|null $promo_block_id
 * @package App\Models
 * @property-read MenuPromoBlock|null $promoBlock
 * @method static \Illuminate\Database\Eloquent\Builder|MenuSlider newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MenuSlider newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MenuSlider query()
 * @method static \Illuminate\Database\Eloquent\Builder|MenuSlider whereHeader($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MenuSlider whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MenuSlider whereImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MenuSlider whereLink($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MenuSlider wherePromoBlockId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MenuSlider whereSubheader($value)
 * @mixin Eloquent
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


    public function getImageAttribute($value): string
    {
        return Storage::url($value);
    }
}
