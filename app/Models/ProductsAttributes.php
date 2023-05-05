<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductsAttributes extends Model
{
    use HasFactory;

    /**
     * Таблица БД, ассоциированная с моделью.
     *
     * @var string
     */
    protected $table = 'products_attributes';


    /**
     * Получить продукт
     */
    public function product(): BelongsTo
    {
        return $this->BelongsTo(Product::class);
    }


    /**
     * Получить атрибут
     */
    public function category(): BelongsTo
    {
        return $this->BelongsTo(Attribute::class);
    }
}
