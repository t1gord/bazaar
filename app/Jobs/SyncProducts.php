<?php

namespace App\Jobs;

use App\Services\MoySklad\MoySkladProductService;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SyncProducts implements ShouldQueue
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
     */
    public function handle(): void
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

        } catch (Exception $e) {
            Log::error($e->getTraceAsString());
        }
    }
}
