<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    /**
     * Таблица БД, ассоциированная с моделью.
     *
     * @var string
     */
    protected $table = 'categories_categories';


    /**
     * Получить id медиафайла категории.
     */
    public function media(): HasMany
    {
        return $this->hasMany(CategoriesMedia::class);
    }

    /**
     * Получить id продуктов для категории
     */
    public function products(): HasMany
    {
        return $this->hasMany(ProductsCategories::class);
    }
}
