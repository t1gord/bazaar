<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * App\Models\UserNotification
 *
 * @property int $id
 * @property int $text_id
 * @property int|null $user_id
 * @property bool $for_all
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $readByUsers
 * @property-read int|null $read_by_users_count
 * @property-read \App\Models\User|null $user
 * @property-read \App\Models\UserNotificationText $value
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotification newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotification newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotification query()
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotification whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotification whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotification whereForAll($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotification whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotification whereTextId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotification whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotification whereUserId($value)
 * @property-read \App\Models\UserNotificationText $text
 * @property int|null $order_id
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotification whereOrderId($value)
 * @property-read \App\Models\Order|null $order
 * @mixin \Eloquent
 */
class UserNotification extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'for_all' => 'boolean',
    ];


    /**
     * Пользователь к которому относится уведомление
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }


    /**
     * Отношение для вывода текста уведомления в админ-панели в виде редактируемых полей
     * @return HasOne
     */
    public function value(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(UserNotificationText::class, 'id','text_id');
    }


    /**
     * Текст уведомления
     * @return BelongsTo
     */
    public function text(): BelongsTo
    {
        return $this->belongsTo(UserNotificationText::class, 'text_id');
    }


    /**
     * Пользователи, прочитавшие уведомление
     * @return BelongsToMany
     */
    public function readByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_read_notifications');
    }

    /**
     * Ордер к которому относится уведомление
     * @return BelongsTo
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    /**
     * Прочитано уведомление или нет (true/false)
     * @param $userId
     * @return bool
     */
    public function isRead($userId): bool
    {
        $read = \DB::table('user_read_notifications')
            ->where('user_notification_id', $this->id)
            ->where('user_id', $userId)
            ->get();

        return $read->isNotEmpty();
    }

    /**
     * Удаление связанного текства с уведомлением for_all
     * @return void
     */
    protected static function booted(): void
    {
        static::deleting(function ($notification) {
            if ($notification->for_all && $notification->text) {
                $notification->text->delete();
            }
        });
    }
}
