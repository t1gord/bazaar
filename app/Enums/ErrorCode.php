<?php

namespace App\Enums;

enum ErrorCode:string
{
    case Type = 'type';
    case Required = 'required';
    case Exists = 'exists';
    case Unique = 'unique';
    case Size = 'size';
    case Valid = 'valid';
    case Unexpected = 'unexpected';
    case Wrong = 'wrong';
}
