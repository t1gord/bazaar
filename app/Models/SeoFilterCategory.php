<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Class SeoFilterCategory
 *
 * @property int $id
 * @property string $seo_url
 * @property string $category_id
 * @property object $filter
 *
 * @package App\Models
 */

class SeoFilterCategory extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'filter' => 'json'
    ];


    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }


    public function menuAttribute(): BelongsTo
    {
        return $this->belongsTo(Attribute::class, 'filter_type', 'id');
    }

}
