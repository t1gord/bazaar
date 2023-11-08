<?php

namespace App\Enums;

/**
 *
 */
enum NotificationPatternAdminEnum
{
    case ORDER_PATTERN;
    case REVIEW_PATTERN;


    public function id(): int
    {
        return match ($this) {
            self::ORDER_PATTERN => 86,
            self::REVIEW_PATTERN => 111,

        };
    }
    public function name(): string
    {
        return match ($this) {
            self::ORDER_PATTERN => 'Шаблон письма заказа админу',
            self::REVIEW_PATTERN => 'Шаблон письма отзыва админу',

        };
    }
}
