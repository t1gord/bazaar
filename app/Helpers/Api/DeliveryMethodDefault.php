<?php

namespace App\Helpers\Api;

use App\Models\User;

class DeliveryMethodDefault
{

    /**
     * @param $id
     * @return void
     */
    public static function reset($id): void
    {
        $user = User::find($id);

        foreach ($user->deliveryMethods as $dm) {
            $dm->update(['default' => false]);
        }
    }


    /**
     * @param $id
     * @return void
     */
    public static function set($id): void
    {
        $user = User::find($id);

        $dm = $user->deliveryMethods->sortBy('id')->first();

        if ($dm) {
            $dm->default = true;
            $dm->save();
        }
    }

}
