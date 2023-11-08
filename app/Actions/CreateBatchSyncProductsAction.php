<?php

namespace App\Actions;

use App\Jobs\SyncProducts;
use App\Services\MoySklad\MoySkladProductService;
use Evgeek\Moysklad\Exceptions\RequestException;

class CreateBatchSyncProductsAction
{
    /**
     * @param MoySkladProductService $productService
     * @param int|null $step
     * @param bool $withImages
     * @return array
     * @throws RequestException
     */
    public static function handle(MoySkladProductService $productService, int $step = null, bool $withImages = true): array
    {
        $batches = [];
        $i = 1;
        $step = $step ?? 100;

        do {
            $limit = $step;
            $offset = ($i - 1) * $step;

            $result = $productService->productsWithoutImages($offset, $limit, true);

            $batches[] = new SyncProducts(offset: $offset, limit: $limit, withImages: $withImages);

            $i++;

            $next = !empty($result->rows);
        } while ($next);

        return $batches;
    }
}
