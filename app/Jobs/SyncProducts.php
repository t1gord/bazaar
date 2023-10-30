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


    public bool $withImages;

    /**
     * Create a new job instance.
     */
    public function __construct($withImages)
    {
        $this->withImages = $withImages;
    }

    /**
     * Execute the job.
     * @param MoySkladProductService $productService
     */
    public function handle(MoySkladProductService $productService): void
    {
        try {
            $i = 1;

            do {
                $limit = $i * 100;
                $offset = ($i - 1) * 100;

                $result = $productService->products($offset, $limit, $this->withImages);

                $i++;

                $next = !empty($result->rows);
            } while ($next);

        } catch (Exception $e) {
            Log::error($e->getTraceAsString());
        }
    }
}
