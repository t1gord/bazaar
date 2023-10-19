<?php

namespace App\Enums;

/**
 * Тип пользователя: частное лицо или юр. лиуо
 */
enum UserType:string
{
    case Private = 'private';
    case Business = 'business';
}
