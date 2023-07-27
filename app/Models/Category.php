<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Kalnoy\Nestedset\NodeTrait;
use Laravel\Scout\Searchable;

/**
 * Class Category
 *
 * @property int $id
 * @property string $name
 * @property string|null $seo_title
 * @property string|null $seo_keywords
 * @property string|null $seo_description
 * @property string|null $description
 * @property string $seo_url
 * @property int $_lft
 * @property int $_rgt
 * @property int|null $parent_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $mysklad_uuid
 * @property bool $active
 * @property string $menu_icon
 *
 * @property CategoriesMedia $media
 * @property Media $images
 * @property Product $products
 * @property Category $children
 * @property Category $parent
 *
 * @package App\Models
 */
class Category extends Model
{
    use HasFactory;
    use NodeTrait;
    use Searchable {
        Searchable::usesSoftDelete insteadof NodeTrait;
    }

    /**
     * Таблица БД, ассоциированная с моделью.
     *
     * @var string
     */
    protected $table = 'categories_categories';

    protected $casts = [
        '_lft' => 'int',
        '_rgt' => 'int',
        'parent_id' => 'int',
        'active' => 'bool'
    ];

    protected $fillable = [
        'name',
        'seo_title',
        'seo_keywords',
        'seo_description',
        'description',
        'seo_url',
        '_lft',
        '_rgt',
        'parent_id',
        'mysklad_uuid',
        'active',
        'menu_icon'
    ];


    /**
     * Получить id медиафайлов категории.
     */
    public function media(): HasMany
    {
        return $this->hasMany(CategoriesMedia::class);
    }


    /**
     * Получить картинки категории
     */
    public function images(): belongsToMany
    {
        return $this->belongsToMany(Media::class, 'categories_media');
    }


    /**
     * Получить продукты для категории
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'products_categories');
    }


    public function seoFilters()
    {
        return $this->hasMany(SeoFilterCategory::class);
    }


    public function searchableAs(): string
    {
        return 'category_index';
    }


    public function toSearchableArray(): array
    {
        return [
            'id' => (int) $this->id,
            'name' => $this->name,
            'code' => $this->seo_url,
        ];
    }

}

