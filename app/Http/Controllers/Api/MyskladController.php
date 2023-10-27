<?php

namespace App\Http\Controllers\Api;

use App\Jobs\SyncCategories;
use App\Jobs\SyncProducts;
use App\Services\MoySklad\MoySkladCategoryService;
use App\Services\MoySklad\MoySkladProductService;
use Evgeek\Moysklad\Exceptions\RequestException;
use Exception;
use Illuminate\Http\JsonResponse;
use stdClass;

class MyskladController extends ApiController
{

    /**
     * @return true
     */
    public function dispatchSyncProducts(): true
    {
        SyncProducts::dispatch();

        return true;
    }


    /**
     * @return true
     */
    public function dispatchSyncCategories(): true
    {
        SyncCategories::dispatch();

        return true;
    }


    /**
     * Ручная выгрузка категорий из Мой Склад
     *
     * @return stdClass
     * @throws RequestException
     */
    public function getCategories(): stdClass
    {
        $limit = null;

        return MoySkladCategoryService::categories($limit);
    }


    /**
     * Ручная выгрузка товаров из Мой Склад
     * Для тестов
     *
     * @return JsonResponse
     */
    public function getProducts(): JsonResponse
    {
        try {
            $i = 1;

            do {
                $limit = $i * 100;
                $offset = ($i - 1) * 100;

                $result = MoySkladProductService::products($offset, $limit);

                $i++;

                $next = !empty($result->rows);
            } while ($next);

            return response()->json(true);

        } catch (Exception $e) {
            return response()->json($e->getTraceAsString());
        }
    }
}
