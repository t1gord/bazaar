<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductsCategories extends Model
{
    use HasFactory;

    /**
     * Таблица БД, ассоциированная с моделью.
     *
     * @var string
     */
    protected $table = 'products_categories';


    /**
     * Получить продукт
     */
//    public function product(): BelongsTo
//    {
//        return $this->BelongsTo(Product::class);
//    }


    /**
     * Получить категорию
     */
//    public function category(): BelongsTo
//    {
//        return $this->BelongsTo(Category::class);
//    }
}
