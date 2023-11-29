<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\UserNotificationText
 *
 * @property int $id
 * @property string $title
 * @property string $text
 * @property bool $is_pattern
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $deleted_at
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotificationText newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotificationText newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotificationText query()
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotificationText whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotificationText whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotificationText whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotificationText whereIsPattern($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotificationText whereText($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotificationText whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotificationText whereUpdatedAt($value)
 * @property-read \App\Models\OrderStatus|null $orderStatus
 * @mixin \Eloquent
 */
class UserNotificationText extends Model
{
    use HasFactory;

    protected $guarded = [];


    /**
     * @return BelongsTo
     */
    public function orderStatus(): BelongsTo
    {
        return $this->belongsTo(OrderStatus::class, 'id');
    }
}
