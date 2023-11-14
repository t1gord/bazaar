<?php

namespace App\Console\Commands;

use App\Actions\CreateBatchSyncProductsAction;
use App\Http\Controllers\Api\MyskladController;
use App\Services\MoySklad\MoySkladProductService;
use Evgeek\Moysklad\Exceptions\RequestException;
use Illuminate\Console\Command;

class SyncFullMoysklad extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'moysklad:sync-full';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Full unloading of products and categories';

    /**
     * Execute the console command.
     * @param MoySkladProductService $productService
     * @param CreateBatchSyncProductsAction $createBatch
     */
    public function handle(MoySkladProductService $productService, CreateBatchSyncProductsAction $createBatch): void
    {
        try {
            (new MyskladController())->dispatchSyncCategories();
            (new MyskladController())->dispatchSyncProducts($productService, $createBatch);
        } catch (RequestException|\Throwable $e) {
        }
    }
}
