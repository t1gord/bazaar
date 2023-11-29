<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\SiteSettings
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $slogan
 * @property string|null $title
 * @property string|null $description
 * @property string|null $phone
 * @property string|null $email
 * @property string|null $address
 * @property string|null $work_time
 * @property string|null $logo
 * @property string|null $favicon
 * @property string|null $copyright
 * @property string|null $min_delivery_price
 * @property string|null $min_count_buy
 * @property string|null $max_shipping_time
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Social> $socials
 * @property-read int|null $socials_count
 * @method static \Illuminate\Database\Eloquent\Builder|SiteSettings newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SiteSettings newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SiteSettings query()
 * @method static \Illuminate\Database\Eloquent\Builder|SiteSettings whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SiteSettings whereCopyright($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SiteSettings whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SiteSettings whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SiteSettings whereFavicon($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SiteSettings whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SiteSettings whereLogo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SiteSettings whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SiteSettings wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SiteSettings whereSlogan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SiteSettings whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SiteSettings whereWorkTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SiteSettings whereMaxShippingTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SiteSettings whereMinCountBuy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SiteSettings whereMinDeliveryPrice($value)
 * @mixin \Eloquent
 */
class SiteSettings extends Model
{
    use HasFactory;

    protected $guarded = [];

    public $timestamps = false;


    /**
     * @return HasMany
     */
    public function socials(): HasMany
    {
        return $this->hasMany(Social::class, 'site_setting_id', 'id');
    }
}
