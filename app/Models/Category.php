<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use \Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Kalnoy\Nestedset\NodeTrait;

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
}

