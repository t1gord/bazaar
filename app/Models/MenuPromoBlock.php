<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class MenuPromoBlock
 *
 * @property int $id
 * @property string $title
 * @package App\Models
 * @property bool $active
 * @property-read Collection<int, MenuSlider> $sliders
 * @property-read int|null $sliders_count
 * @method static \Illuminate\Database\Eloquent\Builder|MenuPromoBlock newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MenuPromoBlock newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MenuPromoBlock query()
 * @method static \Illuminate\Database\Eloquent\Builder|MenuPromoBlock whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MenuPromoBlock whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MenuPromoBlock whereTitle($value)
 * @mixin Eloquent
 */

class MenuPromoBlock extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'title',
        'active'
    ];


    /**
     * @return HasMany
     */
    public function sliders(): HasMany
    {
        return $this->HasMany(MenuSlider::class, 'promo_block_id');
    }
}
