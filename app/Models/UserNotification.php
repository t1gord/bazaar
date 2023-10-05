<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class UserNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'text_id',
        'user_id',
    ];


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }


    public function value(): HasOne
    {
        return $this->hasOne(UserNotificationText::class, 'id', 'text_id');
    }


    public function readByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_read_notifications');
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
