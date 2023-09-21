<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'text_id',
        'user_id',
    ];


    public function text()
    {
        return $this->hasOne(UserNotificationText::class, 'id', 'text_id');
    }

}
