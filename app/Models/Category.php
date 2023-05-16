<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use \Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Kalnoy\Nestedset\NodeTrait;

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
 *
 * @property CategoriesMedia $categories_media
 * @property ProductsCategory $products_category
 *
 * @package App\Models
 */

class Category extends Model
{
    use HasFactory;
    use NodeTrait;
    /**
     * Таблица БД, ассоциированная с моделью.
     *
     * @var string
     */
    protected $table = 'categories_categories';

    protected $casts = [
        '_lft' => 'int',
        '_rgt' => 'int',
        'parent_id' => 'int'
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
        'mysklad_uuid'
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


    /**
     * Получить дочерние категории
     */
    public function children(): HasMany
    {
        return $this->hasMany(static::class, 'parent_id');
    }


    /**
     * Получить родительскую категорию
     */
    public function parent(): belongsTo
    {
        return $this->belongsTo(static::class, 'parent_id');
    }


    public function categories_media()
    {
        return $this->hasOne(CategoriesMedia::class, 'category_id');
    }


    public function products_category()
    {
        return $this->hasOne(ProductsCategory::class, 'category_id');
    }
}

