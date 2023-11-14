<?php

namespace App\Jobs;

use App\Services\MoySklad\MoySkladProductService;
use Evgeek\Moysklad\Exceptions\RequestException;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SyncOneProduct implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public string $productHref;

    /**
     * Create a new job instance.
     */
    public function __construct($productHref)
    {
        $this->productHref = $productHref;
    }


    /**
     * Execute the job.
     * @param MoySkladProductService $productService
     * @throws RequestException
     */
    public function handle(MoySkladProductService $productService): void
    {
        $productService->syncProduct(href: $this->productHref);
    }
}
