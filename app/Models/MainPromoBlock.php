<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class MainPromoBlock
 *
 * @property int $id
 * @property string $title
 * @package App\Models
 * @property bool $active
 * @property-read Collection<int, MainSlider> $sliders
 * @property-read int|null $sliders_count
 * @method static \Illuminate\Database\Eloquent\Builder|MainPromoBlock newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MainPromoBlock newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MainPromoBlock query()
 * @method static \Illuminate\Database\Eloquent\Builder|MainPromoBlock whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MainPromoBlock whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MainPromoBlock whereTitle($value)
 * @mixin Eloquent
 */

class MainPromoBlock extends Model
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
        return $this->hasMany(MainSlider::class, 'promo_block_id');
    }
}
