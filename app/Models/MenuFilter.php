<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuFilter extends Model
{
    use HasFactory;

    /**
     * table menu_filters:
     *
     * id (int)
     * name (char 255)
     * seo_filter_id (int, fk)
     */
}
