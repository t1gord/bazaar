<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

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
 * @mixin \Eloquent
 */
class UserNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'text_id',
        'user_id',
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
     * Текст уведомления
     * @return BelongsTo
     */
    public function value(): BelongsTo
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
}
