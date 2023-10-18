<?php

namespace App\Observers;

use App\Jobs\SendMailChangeOrderStatus;
use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\UserNotification;

class OrderObserver
{
    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        if ($order->getOriginal('status_id') != $order->status_id) {
            dispatch(new SendMailChangeOrderStatus($order));

            $textId = OrderStatus::query()->where('id', $order->status_id)->first()->text_id;
            $userNotification = new UserNotification();
            $userNotification->user_id = $order->user_id;
            $userNotification->text_id = $textId;
            $userNotification->for_all = false;
            $userNotification->save();
        }

    }

    /**
     * Handle the Order "deleted" event.
     */
    public function deleted(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "restored" event.
     */
    public function restored(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "force deleted" event.
     */
    public function forceDeleted(Order $order): void
    {
        //
    }
}
