<?php

namespace App\Jobs;

use App\Actions\UpdateOrderStatus;
use App\Services\MoySklad\MoySkladEntityService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SyncCustomerOrder implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public string $href;

    /**
     * Create a new job instance.
     */
    public function __construct($href)
    {
        $this->href = $href;
    }

    /**
     * Execute the job.
     */
    public function handle(MoySkladEntityService $moySkladEntityService, UpdateOrderStatus $updateOrderStatus): void
    {
        $updateOrderStatus->handle(
            $moySkladEntityService->getCustomerOrderById($this->href)
        );
    }
}
