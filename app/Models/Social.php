<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\Social
 *
 * @property int $id
 * @property string $name
 * @property string|null $logo
 * @property string $link
 * @property int $site_setting_id
 * @property bool $active
 * @property-read \App\Models\SiteSettings $siteSetting
 * @method static \Illuminate\Database\Eloquent\Builder|Social newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Social newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Social query()
 * @method static \Illuminate\Database\Eloquent\Builder|Social whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Social whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Social whereLink($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Social whereLogo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Social whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Social whereSiteSettingId($value)
 * @mixin \Eloquent
 */
class Social extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public $timestamps = false;


    public function siteSetting(): BelongsTo
    {
        return $this->belongsTo(SiteSettings::class, 'site_setting_id', 'id');
    }
}
