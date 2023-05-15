<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use \Illuminate\Database\Eloquent\Relations\HasOne;

class Media extends Model
{
    use HasFactory;

    /**
     * Таблица БД, ассоциированная с моделью.
     *
     * @var string
     */
    protected $table = 'media_media';

    protected $fillable = [
        'file_name',
        'path'
    ];

    public $timestamps = false;

    protected $hidden = ['pivot'];

    /**
     * Получить id продукта, которому принадлежит медиа-файл
     */
    public function product(): HasOne
    {
        return $this->hasOne(ProductsMedia::class);
    }

    /**
     * Получить id категории, которому принадлежит медиа-файл
     */
    public function category(): HasOne
    {
        return $this->hasOne(CategoriesMedia::class);
    }

}
