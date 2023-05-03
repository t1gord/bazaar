<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    /**
     * Таблица БД, ассоциированная с моделью.
     *
     * @var string
     */
    protected $table = 'products_products';


    /**
     * Получить id медиафайлов для продукта
     */
    public function media(): HasMany
    {
        return $this->hasMany(ProductsMedia::class);
    }


    /**
     * Получить id категорий для продукта
     */
    public function categories(): HasMany
    {
        return $this->hasMany(ProductsCategories::class);
    }


    /**
     * Получить id атрибутов для продукта
     */
    public function attributes(): HasMany
    {
        return $this->hasMany(ProductsAttributes::class);
    }
}
