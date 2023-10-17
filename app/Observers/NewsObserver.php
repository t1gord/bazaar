<?php

namespace App\Observers;

use App\Jobs\SendMailNewsAllUsers;
use App\Mail\SendNewsAllUsersToMail;
use App\Mail\SendOrderStatusToMail;
use App\Models\User;
use App\Models\UserNotification;
use Mail;

class NewsObserver
{
    /**
     * Handle the UserNotification "created" event.
     */
    public function created(UserNotification $userNotification): void
    {
        $users = User::all();
        foreach ($users as $user){

        dispatch(new SendMailNewsAllUsers($userNotification, $user));
    }
    }

    /**
     * Handle the UserNotification "updated" event.
     */
    public function updated(UserNotification $userNotification): void
    {
        //
    }

    /**
     * Handle the UserNotification "deleted" event.
     */
    public function deleted(UserNotification $userNotification): void
    {
        //
    }

    /**
     * Handle the UserNotification "restored" event.
     */
    public function restored(UserNotification $userNotification): void
    {
        //
    }

    /**
     * Handle the UserNotification "force deleted" event.
     */
    public function forceDeleted(UserNotification $userNotification): void
    {
        //
    }
}
