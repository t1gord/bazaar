<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class MenuSeoFilterCategory
 *
 * @property int $id
 * @property int $seo_filter_id
 * @property string $menu_icon
 * @package App\Models
 * @property-read \App\Models\SeoFilterCategory $seoFilter
 * @method static \Illuminate\Database\Eloquent\Builder|MenuSeoFilterCategory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MenuSeoFilterCategory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MenuSeoFilterCategory query()
 * @method static \Illuminate\Database\Eloquent\Builder|MenuSeoFilterCategory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MenuSeoFilterCategory whereMenuIcon($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MenuSeoFilterCategory whereSeoFilterId($value)
 * @mixin \Eloquent
 */

class MenuSeoFilterCategory extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $guarded = [];


    /**
     * @return BelongsTo
     */
    public function seoFilter(): BelongsTo
    {
        return $this->belongsTo(SeoFilterCategory::class, 'seo_filter_id','id');
    }

}
