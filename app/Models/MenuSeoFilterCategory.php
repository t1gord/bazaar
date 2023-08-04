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
 *
 * @package App\Models
 */

class MenuSeoFilterCategory extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $guarded = [];

    public function seoFilter(): BelongsTo
    {
        return $this->belongsTo(SeoFilterCategory::class, 'seo_filter_id','id');
    }

}
