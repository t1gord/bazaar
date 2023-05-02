<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Media extends Model
{
    use HasFactory;

    /**
     * Таблица БД, ассоциированная с моделью.
     *
     * @var string
     */
    protected $table = 'media_media';


    /**
     * Получить продукт, которому принадлежит медиа-файл
     */
    public function product(): BelongsTo
    {
        return $this->BelongsTo(Product::class);
    }


    /**
     * Получить категорию, которой принадлежит медиа-файл
     */
    public function category(): BelongsTo
    {
        return $this->BelongsTo(Category::class);
    }
}
