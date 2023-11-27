<?php

namespace App\Actions;

use App\Helpers\Api\ImageHelper;
use App\Models\Media;

class DeleteAloneMediasAction
{
    /**
     * @return void
     */
    public static function handle(): void
    {
        $aloneMedias = Media::whereDoesntHave('product')
            ->whereDoesntHave('category')
            ->whereDoesntHave('user')
            ->get();

        try {
            ImageHelper::delete($aloneMedias);
        } catch (\Exception $e) {
            \Log::error($e->getMessage());
        }
    }
}
