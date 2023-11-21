<?php

namespace App\Helpers\Constants;

class MoyskladOrderStatus
{
    const NEW = "Новый";
    const CONFIRMED = 'Подтвержден';
    const PICKED = 'Собран';
    const SHIPPED = 'Отгружен';
    const DELIVERED = 'Доставлен';
    const RECEIVED = 'Получено Адресатом';
}
