<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class CategoriesMedia
 *
 * @property int $media_id
 * @property int $category_id
 *
 * @property MediaMedia $media_media
 * @property CategoriesCategory $categories_category
 *
 * @package App\Models
 */
class CategoriesMedia extends Model
{

    use HasFactory;

    /**
     * Таблица БД, ассоциированная с моделью.
     *
     * @var string
     */
    protected $table = 'categories_media';

    /**
     * primaryKey
     *
     * @var integer
     * @access protected
     */
    protected $primaryKey = null;



    protected $fillable = [
        'media_id',
        'category_id'
    ];


    public $incrementing = false;
	  public $timestamps = false;

    protected $casts = [
      'media_id' => 'int',
      'category_id' => 'int'
    ];

    public function media_media(): BelongsTo
    {
      return $this->belongsTo(MediaMedia::class, 'media_id');
    }

    public function categories_category(): BelongsTo
    {
      return $this->belongsTo(CategoriesCategory::class, 'category_id');
    }

    /**
     * Получить категорию
     */
    public function category(): BelongsTo
    {
        return $this->BelongsTo(Category::class);
    }

    /**
     * Получить медиа-файл
     */
    public function media(): BelongsTo
    {
        return $this->BelongsTo(Media::class);
    }

}
