<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Class SeoFilterCategory
 *
 * @property int $id
 * @property string $seo_url
 * @property string $category_id
 * @property object $filter
 *
 * @package App\Models
 */

class SeoFilterCategory extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'filter' => 'json'
    ];


    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    /** filterProps:
     *  - ЧПУ:
     *  - Категория: 1,
     *  - Свойства товаров:
     *  -- attribute_id: value_id
     *  .....
     *  -- attribute_id: value_id
     *
     *
     * table seo_filter_categories:
     *
     * id (int)
     * seo_url (char 255)
     * filter (json?)
     *
     *
     * пример данных в поле filter: {cat:1,props{1:2,2:2,3:7,4:6}}
     *
     */
}
