<?php

namespace App\Enums;

/**
 *
 */
enum NotificationTemplateAdminEnum
{
    case ORDER_NEW_MAIL;
    case ORDER_CONFIRMED_MAIL;
    case ORDER_PICKED_MAIL;
    case ORDER_SHIPPED_MAIL;
    case ORDER_DELIVERED_MAIL;
    case ORDER_RECEIVED_MAIL;

    case ORDER_ADMIN_MAIL_TEMPLATE;
    case REVIEW_ADMIN_MAIL_TEMPLATE;

    case NEW_USER_MAIL_TEMPLATE;
    case RESTORE_PASSWORD_MAIL_TEMPLATE;

    public function id(): int
    {
        return match ($this) {
            self::ORDER_NEW_MAIL => 1,
            self::ORDER_CONFIRMED_MAIL => 2,
            self::ORDER_PICKED_MAIL => 3,
            self::ORDER_SHIPPED_MAIL => 4,
            self::ORDER_DELIVERED_MAIL => 5,
            self::ORDER_RECEIVED_MAIL => 6,
            self::ORDER_ADMIN_MAIL_TEMPLATE => 7,
            self::REVIEW_ADMIN_MAIL_TEMPLATE => 8,
            self::NEW_USER_MAIL_TEMPLATE => 9,
            self::RESTORE_PASSWORD_MAIL_TEMPLATE => 10,

        };
    }
    public function name(): string
    {
        return match ($this) {
            self::ORDER_NEW_MAIL => 'Шаблон письма нового заказа',
            self::ORDER_CONFIRMED_MAIL => 'Шаблон письма заказ принят',
            self::ORDER_PICKED_MAIL => 'Шаблон письма заказ собран',
            self::ORDER_SHIPPED_MAIL => 'Шаблон письма заказ отгружен',
            self::ORDER_DELIVERED_MAIL => 'Шаблон письма заказ доставлен',
            self::ORDER_RECEIVED_MAIL => 'Шаблон письма заказ получен',
            self::ORDER_ADMIN_MAIL_TEMPLATE => 'Шаблон письма заказа админу',
            self::REVIEW_ADMIN_MAIL_TEMPLATE => 'Шаблон письма отзыва админу',
            self::NEW_USER_MAIL_TEMPLATE => 'Шаблон письма отправки данных новому пользователю',
            self::RESTORE_PASSWORD_MAIL_TEMPLATE => 'Шаблон письма воставновления пароля пользователю',

        };
    }
}
