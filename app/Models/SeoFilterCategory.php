<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

/**
 * Class SeoFilterCategory
 *
 * @property int $id
 * @property string $seo_url
 * @property string $category_id
 * @property object $filter
 * @package App\Models
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property string|null $seo_title
 * @property string|null $seo_keywords
 * @property string|null $seo_description
 * @property string|null $description
 * @property bool $active
 * @property string|null $name
 * @property bool $show_in_menu
 * @property int|null $filter_type
 * @property-read \App\Models\Category|null $category
 * @property-read \App\Models\Attribute|null $menuAttribute
 * @method static \Illuminate\Database\Eloquent\Builder|SeoFilterCategory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SeoFilterCategory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SeoFilterCategory query()
 * @method static \Illuminate\Database\Eloquent\Builder|SeoFilterCategory whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SeoFilterCategory whereCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SeoFilterCategory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SeoFilterCategory whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SeoFilterCategory whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SeoFilterCategory whereFilter($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SeoFilterCategory whereFilterType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SeoFilterCategory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SeoFilterCategory whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SeoFilterCategory whereSeoDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SeoFilterCategory whereSeoKeywords($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SeoFilterCategory whereSeoTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SeoFilterCategory whereSeoUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SeoFilterCategory whereShowInMenu($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SeoFilterCategory whereUpdatedAt($value)
 * @property string|null $menu_icon
 * @property-read \App\Models\Url|null $url
 * @method static \Illuminate\Database\Eloquent\Builder|SeoFilterCategory whereMenuIcon($value)
 * @property-read \Kalnoy\Nestedset\Collection<int, \App\Models\Category> $categories
 * @property-read int|null $categories_count
 * @mixin \Eloquent
 */
class SeoFilterCategory extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'filter' => 'json'
    ];


    /**
     * @return BelongsTo
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }


    /**
     * @return BelongsToMany
     */
    public function categories():BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'category_attributes', 'attribute_id', 'category_id');
    }


    /**
     * @return BelongsTo
     */
    public function menuAttribute(): BelongsTo
    {
        return $this->belongsTo(Attribute::class, 'filter_type', 'id');
    }


    /**
     * Получить url SEO фильтра.
     */
    public function url(): MorphOne
    {
        return $this->morphOne(Url::class, 'urlable');
    }


    /**
     * @return bool|null
     */
    public function delete(): ?bool
    {
        $this->url()->delete();

        return parent::delete();
    }
}
