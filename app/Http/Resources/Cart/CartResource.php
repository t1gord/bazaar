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
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $query = $request->input('query', false);
        $cookieCart = $request->cookie('cart', false);

        if(!$query) {
            if ($cookieCart) {
                $product = new CartProductResource(Product::find($this->id));
                $quantity = $this->qnt;
            }
        } else {
            $product = new CartProductResource($this->product);
            $quantity = $this->quantity;
        }

        return [
            'cart_id' => ($this->cart_id) ?? null,
            'product' => $product,
            'quantity' => $quantity,
            'user_id' => ($this->user_id) ?? null
        ];
    }
}
