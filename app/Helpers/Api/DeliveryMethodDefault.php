<?php

namespace App\Helpers\Api;

use App\Models\User;

/**
 * Вспомогательный класс для сброса и установки дефолтного способа получения
 */
class DeliveryMethodDefault
{

    /**
     * Сбрасывает дефолтный способ получения.
     * @param int $id
     * @return void
     */
    public static function reset(int $id): void
    {
        $user = User::find($id);

        foreach ($user->deliveryMethods as $dm) {
            $dm->update(['default' => false]);
        }
    }


    /**
     * Устанавливает последний способ получения как дефолтный
     * @param int $id
     * @return void
     */
    public static function set(int $id): void
    {
        $user = User::find($id);

        $dm = $user->deliveryMethods->sortBy('id')->first();

        if ($dm) {
            $dm->default = true;
            $dm->save();
        }
    }

}
