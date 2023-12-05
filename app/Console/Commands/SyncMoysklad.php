<?php

namespace App\Console\Commands;

use App\Actions\CreateBatchSyncProductsAction;
use App\Http\Controllers\Api\MyskladController;
use App\Services\MoySklad\MoySkladProductService;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Console\Command;

class SyncMoysklad extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'moysklad:sync';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Unloading of products and categories without images';

    /**
     * Execute the console command.
     * @param MoySkladProductService $productService
     * @param CreateBatchSyncProductsAction $createBatch
     */
    public function handle(MoySkladProductService $productService, CreateBatchSyncProductsAction $createBatch): void
    {
        try {
            (new MyskladController())->dispatchSyncCategories();
            (new MyskladController())->dispatchSyncProductsWithoutImages($productService, $createBatch);
        } catch (RequestException|\Throwable $e) {
        }
    }
}
