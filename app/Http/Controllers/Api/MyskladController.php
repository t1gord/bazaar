<?php

namespace App\Http\Controllers\Api;

use App\Actions\CreateBatchSyncProductsAction;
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
use Throwable;

class MyskladController extends ApiController
{

    /**
     * @param MoySkladProductService $productService
     * @param CreateBatchSyncProductsAction $createBatch
     * @return string
     * @throws Throwable
     */
    public function dispatchSyncProducts(
        MoySkladProductService        $productService,
        CreateBatchSyncProductsAction $createBatch
    ): string
    {
        $batch = Bus::batch($createBatch->handle($productService))->dispatch();

        return $batch->id;
    }


    public function dispatchSyncCategories()
    {
        SyncCategories::dispatch();

        return response()->json(true);
    }


    /**
     * @param MoySkladProductService $productService
     * @param CreateBatchSyncProductsAction $createBatch
     * @return string
     * @throws RequestException
     * @throws Throwable
     */
    public function dispatchSyncProductsWithoutImages(
        MoySkladProductService        $productService,
        CreateBatchSyncProductsAction $createBatch
    ): string
    {
        // TODO: сделать отдельный метод в MoySkladProductService для синхронизации без Картинок
        $batch = Bus::batch($createBatch->handle($productService, 500, false))->dispatch();

        return $batch->id;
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
     * Выгрузка из МойСклад 1 товара. Ручной запуск или вебхуком.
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


    /**
     * Ручная выгрузка товаров из Мой Склад
     * Для тестов
     *
     * @param MoySkladProductService $productService
     * @return JsonResponse
     */
    public function getProducts(MoySkladProductService $productService): JsonResponse
    {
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
}
