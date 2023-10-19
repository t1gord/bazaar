<?php

namespace App\Helpers\Api;

use App\Models\UserFavoriteProduct;
use Exception;

/**
 * Вспомогательный класс для работы с Избранными товарами
 */
class Favorite
{
    /**
     * Переносит избранные товары из cookies в БД
     * @param array $query
     * @param int|null $userId
     * @return Exception|true
     */
    public static function importFromCookie(array $query, int $userId = null): true|Exception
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
