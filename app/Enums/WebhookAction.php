<?php

namespace App\Enums;

enum WebhookAction
{
    case CREATE;
    case UPDATE;
    case DELETE;
}
