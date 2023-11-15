<?php

namespace App\Enums;

/**
 *
 */
enum NotificationTemplateAdminEnum
{
    case ORDER_ADMIN_MAIL_TEMPLATE;
    case REVIEW_ADMIN_MAIL_TEMPLATE;

    case NEW_USER_MAIL_TEMPLATE;
    case RESTORE_PASSWORD_MAIL_TEMPLATE;

    public function id(): int
    {
        return match ($this) {
            self::ORDER_ADMIN_MAIL_TEMPLATE => 6,
            self::REVIEW_ADMIN_MAIL_TEMPLATE => 7,
            self::NEW_USER_MAIL_TEMPLATE => 8,
            self::RESTORE_PASSWORD_MAIL_TEMPLATE => 10,

        };
    }
    public function name(): string
    {
        return match ($this) {
            self::ORDER_ADMIN_MAIL_TEMPLATE => 'Шаблон письма заказа админу',
            self::REVIEW_ADMIN_MAIL_TEMPLATE => 'Шаблон письма отзыва админу',
            self::NEW_USER_MAIL_TEMPLATE => 'Шаблон письма отправки данных новому пользователю',
            self::RESTORE_PASSWORD_MAIL_TEMPLATE => 'Шаблон письма воставновления пароля пользователю',

        };
    }
}
