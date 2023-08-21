<?php

namespace App\Jobs;

use App\Helpers\Moysklad\Sync;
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
            for ($i = 1; $i < 35; $i++) {
                $limit = $i*100;
                $offset = ($i-1) * 100;
                Sync::products($offset, $limit);
                sleep(1);
            }
        } catch (Exception $e) {
            Log::error($e->getTraceAsString());
        }
    }
}
