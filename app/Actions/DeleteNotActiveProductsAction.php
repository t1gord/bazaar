<?php

namespace App\Actions;

use App\Models\Product;

class DeleteNotActiveProductsAction
{
    /**
     * @return string|true
     */
    public static function handle(): true|string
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
