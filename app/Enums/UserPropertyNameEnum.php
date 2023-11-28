<?php

namespace App\Enums;

enum UserPropertyNameEnum: string
{
    case INN = 'ИНН';
    case KPP = 'КПП';
    case LEGAL_NAME = 'Юридическое название';
    case CITY = 'Город';
}
