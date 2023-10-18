<?php

namespace App\Helpers\Mail;

use App\Jobs\SendMailChangeOrderStatus;
use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\UserNotification;

class ChangeOrderStatus
{
    public static function sendMailAndSave(Order $order)
    {
        dispatch(new SendMailChangeOrderStatus($order));

        $textId = OrderStatus::query()->where('id', $order->status_id)->first()->text_id;

        $userNotification = new UserNotification();
        $userNotification->user_id = $order->user_id;
        $userNotification->text_id = $textId;
        $userNotification->for_all = false;
        $userNotification->save();
    }
}
