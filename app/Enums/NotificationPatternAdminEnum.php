<?php

namespace App\Enums;

/**
 *
 */
enum NotificationPatternAdminEnum
{
    case ORDER_PATTERN;
    case REVIEW_PATTERN;

    case NEW_USER_PATTERN;

    public function id(): int
    {
        return match ($this) {
            self::ORDER_PATTERN => 6,
            self::REVIEW_PATTERN => 7,
            self::NEW_USER_PATTERN => 8,

        };
    }
    public function name(): string
    {
        return match ($this) {
            self::ORDER_PATTERN => 'Шаблон письма заказа админу',
            self::REVIEW_PATTERN => 'Шаблон письма отзыва админу',
            self::NEW_USER_PATTERN => 'Шаблон письма отправки данных новому пользователю',

        };
    }
}
