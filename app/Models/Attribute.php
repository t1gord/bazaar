<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Attribute extends Model
{
    use HasFactory;

    /**
     * Таблица БД, ассоциированная с моделью.
     *
     * @var string
     */
    protected $table = 'attributes_attributes';


    /**
     * Получить продукты для аттрибута
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'products_attributes');
    }
}
