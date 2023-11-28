<?php

namespace App\Utilities;

class CheckStringData
{
    /**
     * @param string $string
     * @return bool
     */
    public static function isEmail(string $string): bool
    {
        if(str_contains($string, '@')) {
            return true;
        }

        return false;
    }
}
