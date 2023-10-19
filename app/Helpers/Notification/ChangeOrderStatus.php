<?php

namespace App\Helpers\Notification;

use App\Models\Order;
use App\Models\UserNotification;

/**
 * Вспомогательный класс для обработки события смены статуса заказа
 */
class ChangeOrderStatus
{
    /**
     * Создает уведомление в личном кабинете пользователя о смене статуса заказа
     * @param Order $order
     * @return void
     */
    public static function createNotification(Order $order): void
    {
        $textId = $order->status?->notificationText?->id;

        if ($textId) {
            $userNotification = new UserNotification();
            $userNotification->user_id = $order->user_id;
            $userNotification->text_id = $textId;
            $userNotification->for_all = false;
            $userNotification->save();
        } else {
            \Log::error(
                "UserNotification! App\Helpers\Notification::createNotification():
            У статуса заказа id:{$order->status_id} нет шаблона для уведомления"
            );
        }
    }
}
