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
 * @property Media $media
 * @property Category $category
 * @package App\Models
 * @method static \Illuminate\Database\Eloquent\Builder|CategoriesMedia newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CategoriesMedia newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CategoriesMedia query()
 * @method static \Illuminate\Database\Eloquent\Builder|CategoriesMedia whereCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CategoriesMedia whereMediaId($value)
 * @mixin \Eloquent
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
