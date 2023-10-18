<?php

namespace App\Observers;

use App\Helpers\Constants\Subscription;
use App\Jobs\SendMailNewsAllUsers;
use App\Models\User;
use App\Models\UserNotification;

class NewsObserver
{
    /**
     * Handle the UserNotification "created" event.
     */
    public function created(UserNotification $userNotification): void
    {
        if ($userNotification->for_all) {
            $users = User::query()->whereHas('subscriptions', function ($query) {
                $query->where('subscription_id', Subscription::NEWS);
            })->get();

            foreach ($users as $user) {
                dispatch(new SendMailNewsAllUsers($userNotification, $user));
            }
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
