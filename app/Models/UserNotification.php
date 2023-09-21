<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class UserNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'text_id',
        'user_id',
    ];


    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }


    public function value(): HasOne
    {
        return $this->hasOne(UserNotificationText::class, 'id', 'text_id');
    }

    public function isRead($userId): bool
    {
        $read = \DB::table('user_read_notifications')
            ->where('user_notification_id', $this->id)
            ->where('user_id', $userId)
            ->get();

        return $read->isNotEmpty();
    }
}
