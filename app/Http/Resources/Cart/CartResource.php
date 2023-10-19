<?php

namespace App\Http\Resources\Cart;

use App\Http\Resources\Product\CartProductResource;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Cart $this */

        $cookieCart = $request->cookie('cart');

        if ($cookieCart) {
            $product = new CartProductResource(Product::find($this->id));
            $quantity = $this->qnt;
        } else {
            $product = new CartProductResource($this->product);
            $quantity = $this->quantity;
        }

        return [
            'product' => $product,
            'quantity' => $quantity,
        ];
    }
}
