<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeoFilterCategory extends Model
{
    use HasFactory;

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
