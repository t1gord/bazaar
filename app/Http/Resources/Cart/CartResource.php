<?php

namespace App\Http\Resources\Cart;

use App\Http\Resources\Product\CartProductResource;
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
        return [
            'cart_id' => $this->cart_id,
            'product' => new CartProductResource($this->product),
            'quantity' => $this->quantity,
            'user_id' => $this->user_id
        ];
    }
}
