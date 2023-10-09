<?php

namespace App\Helpers\Api;

use App\Models\UserFavoriteProduct;
use App\Traits\ApiResponse;
use Exception;

class Favorite
{
    use ApiResponse;

    /**
     * @param $query
     * @param $userId
     * @return Exception|true
     */
    public static function importFromCookie($query, $userId = null): true|Exception
    {
        $cookieFavorite = $query['cookieFavorite'] ?? false;

        $userId = $userId ?: $query['userId'];


        $upsertData = [];
        foreach ($cookieFavorite as $productId) {
            $upsertData[] = ['user_id' => $userId, 'product_id' => $productId];
        }

        try {
            UserFavoriteProduct::upsert(
                $upsertData,
                ['user_id', 'product_id'],
                ['user_id', 'product_id']
            );

            return true;
        } catch (Exception $e) {
            return $e;
        }
    }
}
