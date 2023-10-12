<?php

namespace App\Enums;

enum OrderStatus
{
    case NEW;
    case CONFIRMED;
    case PICKED;
    case SHIPPED;
    case DELIVERED;
    case RECEIVED;


    public function id(): int
    {
        return match ($this) {
            self::NEW => 1,
            self::CONFIRMED => 2,
            self::PICKED => 3,
            self::SHIPPED => 4,
            self::DELIVERED => 5,
            self::RECEIVED => 6,
        };
    }


    public function name(): string
    {
        return match ($this) {
            self::NEW => 'новый',
            self::CONFIRMED => 'подтвержден',
            self::PICKED => 'собран',
            self::SHIPPED => 'отгружен',
            self::DELIVERED => 'доставлен',
            self::RECEIVED => 'получен',
        };
    }
}
