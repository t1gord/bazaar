<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * App\Models\OrderStatusEnum
 *
 * @property int $id
 * @property string $name
 * @property \Illuminate\Support\Carbon|null $reated_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|OrderStatus newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|OrderStatus newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|OrderStatus query()
 * @method static \Illuminate\Database\Eloquent\Builder|OrderStatus whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrderStatus whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrderStatus whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrderStatus whereUpdatedAt($value)
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property int|null $text_id
 * @property-read \App\Models\UserNotificationText|null $notificationText
 * @method static \Illuminate\Database\Eloquent\Builder|OrderStatus whereTextId($value)
 * @property-read \App\Models\UserNotificationText|null $text
 * @property int|null $mail_text_id
 * @property-read \App\Models\UserNotificationText|null $mailText
 * @method static \Illuminate\Database\Eloquent\Builder|OrderStatus whereMailTextId($value)
 * @mixin \Eloquent
 */
class OrderStatus extends Model
{
    use HasFactory;

    protected $hidden = ['created_at', 'updated_at'];


    /**
     * Текст уведомления статуса заказа
     * @return HasOne
     */
    public function notificationText(): HasOne
    {
        return $this->hasOne(UserNotificationText::class, 'id','text_id');
    }


    /**
     * @return BelongsTo
     */
    public function text(): BelongsTo
    {
        return $this->belongsTo(UserNotificationText::class, 'text_id');
    }


    /**
     * @return BelongsTo
     */
    public function mailText(): belongsTo
    {
        return $this->belongsTo(MailTemplate::class, 'mail_text_id');
    }
}
