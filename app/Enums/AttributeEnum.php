<?php

namespace App\Enums;

/**
 * Class AttributeEnum
 * Свойства товаров
 *
 * @package App\Enums
 */
enum AttributeEnum
{
    case ARTICLE;
    case HIT;
    case NEW;
    case SALE;
    case PRICE;
    case COLOR;
    case MEASURE;

    /**
     * @return int
     */
    public function id(): int
    {
        return match ($this) {
            self::ARTICLE => 16,
            self::HIT => 5,
            self::NEW => 3,
            self::SALE => 4,
            self::PRICE => 20,
            self::COLOR => 11,
            self::MEASURE => 19,
        };
    }

    /**
     * @return string
     */
    public function name(): string
    {
        return match ($this) {
            self::ARTICLE => 'Артикул',
            self::HIT => 'Хит',
            self::NEW => 'Новинка',
            self::SALE => 'Скидка',
            self::PRICE => 'Цена',
            self::COLOR => 'Цвет',
            self::MEASURE => 'Единица измерения',
        };
    }
}
