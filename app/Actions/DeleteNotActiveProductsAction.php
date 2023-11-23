<?php

namespace App\Actions;

use App\Models\Product;

class DeleteNotActiveProductsAction
{
    public static function handle()
    {
        try {
            $products = Product::where('active', false)->get();
            foreach ($products as $product) {
                $product->delete();
            }
        } catch (\Exception $exception) {
            \Log::error($exception->getMessage());
            return $exception->getMessage();
        }

        return true;
    }
}
