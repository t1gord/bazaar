<?php

namespace App\Observers;

use App\Enums\OrderStatusEnum;
use App\Helpers\Notification\ChangeOrderStatus;
use App\Jobs\SendDelayedTaskForReceivedStatus;
use App\Jobs\SendMailChangeOrderStatus;
use App\Models\Order;

class OrderObserver
{
    /**
     * Handle the Order "created" event.
     * @param Order $order
     */
    public function created(Order $order): void
    {
        if ($order->status_id == OrderStatusEnum::NEW->id()) {
            dispatch(new SendMailChangeOrderStatus($order));

            ChangeOrderStatus::createNotification($order);
            ChangeOrderStatus::createNotificationAdmin($order);
        }
    }

    /**
     * Handle the Order "updated" event.
     * @param Order $order
     */
    public function updated(Order $order): void
    {

        if ($order->wasChanged('status_id')) {
            if ($order->status_id == OrderStatusEnum::RECEIVED->id()) {
                SendDelayedTaskForReceivedStatus::dispatch($order)->delay(now()->addHours(24));
            } else {
                SendMailChangeOrderStatus::dispatch($order);
                ChangeOrderStatus::createNotification($order);
            }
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
