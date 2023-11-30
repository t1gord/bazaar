<?php

namespace App\Enums;

/**
 * Class OrderStatusEnum
 * Статусы заказа
 *
 * @package App\Enums
 */
enum OrderStatusEnum
{
    case NEW;
    case CONFIRMED;
    case PICKED;
    case SHIPPED;
    case DELIVERED;
    case RECEIVED;


    /**
     * id статуса заказа в БД
     * @return int
     */
    public function id(): int
    {
        return match ($this) {
            self::NEW => 1,
            self::CONFIRMED => 2,
            self::PICKED => 3,
            self::SHIPPED => 5,
            self::DELIVERED => 4,
            self::RECEIVED => 6,
        };
    }


    /**
     * Текстовое значение статуса заказа. Для сохранения в БД
     * @return string
     */
    public function name(): string
    {
        return match ($this) {
            self::NEW => 'принят',
            self::CONFIRMED => 'подтвержден',
            self::PICKED => 'собран',
            self::SHIPPED => 'отгружен',
            self::DELIVERED => 'доставлен',
            self::RECEIVED => 'получен',
        };
    }
}
