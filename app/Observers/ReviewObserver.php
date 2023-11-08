<?php

namespace App\Observers;

use App\Jobs\SendMailReviewAdmin;
use App\Jobs\SendMailReviewUser;
use App\Models\Review;
use App\Models\UserNotificationText;

class ReviewObserver
{
    /**
     * Handle the Review "created" event.
     */
    public function created(Review $review): void
    {
        dispatch(new SendMailReviewUser($review));
        dispatch(new SendMailReviewAdmin($review));
    }

    /**
     * Handle the Review "updated" event.
     */
    public function updated(Review $review): void
    {
        //
    }

    /**
     * Handle the Review "deleted" event.
     */
    public function deleted(Review $review): void
    {
        //
    }

    /**
     * Handle the Review "restored" event.
     */
    public function restored(Review $review): void
    {
        //
    }

    /**
     * Handle the Review "force deleted" event.
     */
    public function forceDeleted(Review $review): void
    {
        //
    }
}
