<?php

namespace App\Jobs;

use App\Services\MoySklad\MoySkladCategoryService;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SyncCategories implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     * @param MoySkladCategoryService $categoryService
     */
    public function handle(MoySkladCategoryService $categoryService): void
    {
        try {
            $categoryService->categories();
        } catch (Exception $e) {
            Log::error($e->getTraceAsString());
        }
    }
}
