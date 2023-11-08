<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;

class DeactivateProducts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'products:deactivate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Deactivate all products before synchronization with Moysklad';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        Product::query()->update(['active' => false]);
    }
}
