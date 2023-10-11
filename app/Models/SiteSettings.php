<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SiteSettings extends Model
{
    use HasFactory;

    protected $guarded = [];

    public $timestamps = false;


    public function socials(): HasMany
    {
        return $this->hasMany(Social::class, 'site_id', 'id');
    }
}
