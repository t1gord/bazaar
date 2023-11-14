<?php

namespace App\Utilities;

class RandomNumberString
{
    /**
     * @param int $length
     * @return string
     * @throws \Exception
     */
    public static function generate(int $length = 10): string
    {
        $characters = '0123456789';
        $charactersLength = strlen($characters);
        $randomString = '';

        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[random_int(0, $charactersLength - 1)];
        }

        return $randomString;
    }
}
