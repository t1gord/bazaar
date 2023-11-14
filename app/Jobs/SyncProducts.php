<?php

namespace App\Jobs;

use App\Services\MoySklad\MoySkladProductService;
use Exception;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SyncProducts implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    protected bool $withImages;
    protected int $offset;
    protected int $limit;
    public int $timeout = 300;

    /**
     * Create a new job instance.
     */
    public function __construct(int $offset, int $limit, bool $withImages)
    {
        $this->withImages = $withImages;
        $this->offset = $offset;
        $this->limit = $limit;
    }

    /**
     * Execute the job.
     * @param MoySkladProductService $productService
     */
    public function handle(MoySkladProductService $productService): void
    {
        try {
            if ($this->withImages) {
                $productService->products($this->offset, $this->limit);
            } else {
                $productService->productsWithoutImages($this->offset, $this->limit);
            }

        } catch (Exception $e) {
            Log::error($e->getMessage());
        }
    }
}
