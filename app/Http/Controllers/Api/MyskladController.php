<?php

namespace App\Http\Controllers\Api;

use App\Jobs\SyncCategories;
use App\Jobs\SyncProducts;
use App\Services\MoySklad\MoySkladCategoryService;
use App\Services\MoySklad\MoySkladProductService;
use Evgeek\Moysklad\Exceptions\RequestException;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Bus;
use stdClass;

class MyskladController extends ApiController
{

    /**
     * @throws \Throwable
     * @throws RequestException
     */
    public function dispatchSyncProducts(MoySkladProductService $productService)
    {
        // TODO: перенести в Action или в Service
        $batches = [];
        $i = 1;

        do {
            $limit = $i * 100;
            $offset = ($i - 1) * 100;

            $result = $productService->products($offset, $limit, false, true);

            $batches[] = new SyncProducts(offset: $offset, limit: $limit, withImages: true);

            $i++;

            $next = !empty($result->rows);
        } while ($next);

        $batch = Bus::batch($batches)->dispatch();

        return $batch->id;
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
     * @return true
     */
    public function dispatchSyncProductsWithoutImages(): true
    {
        SyncProducts::dispatch(withImages: false);

        return true;
    }


    /**
     * Ручная выгрузка категорий из Мой Склад
     *
     * @param MoySkladCategoryService $categoryService
     * @return stdClass
     * @throws RequestException
     */
    public function getCategories(MoySkladCategoryService $categoryService): stdClass
    {
        $limit = null;

        return $categoryService->categories($limit);
    }


    /**
     * Ручная выгрузка товаров из Мой Склад
     * Для тестов
     *
     * @param MoySkladProductService $productService
     */
    public function getProducts(MoySkladProductService $productService)
    {
//        return $productService->products(0, 99, test: true);
        try {
            $i = 1;

            do {
                $limit = $i * 100;
                $offset = ($i - 1) * 100;

                $result = $productService->products($offset, $limit);

                $i++;

                $next = !empty($result->rows);
            } while ($next);

            return response()->json(true);

        } catch (Exception $e) {
            return response()->json($e->getTraceAsString());
        }
    }


    /**
     * Ручная выгрузка 1 товара
     *
     * @param Request $request
     * @param MoySkladProductService $productService
     * @return JsonResponse
     * @throws RequestException
     */
    public function syncProduct(Request $request, MoySkladProductService $productService): JsonResponse
    {
        return response()->json($productService->syncProduct($request->input('id')));
    }
}
