<?php

namespace App\Http\Resources\User;

use App\Http\Resources\DeliveryMethodResource;
use App\Http\Resources\Product\OrderProductResource;
use App\Models\DeliveryMethod;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;

/**
 * @mixin Order
 */
class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $products = [];

        foreach ($this->carts()->with('product')->get() as $cart) {
            $product = $cart->product()->with('images')->first();
            if ($product !== null) {
                $product->quantity = $cart?->quantity;
                $products[] = $product;
            }
        }


        return [
            'id' => $this->id,
            'innerId' => $this->inner_id,
            'status' => optional($this->status)->name,
            'payment' => PaymentMethod::where('id', $this->payment_method_id)->first(),
            'deliveryData' => new DeliveryMethodResource(DeliveryMethod::where('id', $this->delivery_method_id)->first()),
            'productsCount' => $this->carts_count,
            'sumTotal' => $this->total_sum,
            'createdAt' => $this->created_at->translatedFormat('d M Y H:i'),
            'products' => OrderProductResource::collection($products),
        ];
    }
}
