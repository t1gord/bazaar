<?php

namespace App\Http\Resources\User;

use App\Http\Resources\DeliveryMethodResource;
use App\Http\Resources\Product\OrderProductResource;
use App\Models\DeliveryMethod;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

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
        $sumTotal = 0;

        foreach ($this->carts()->with('product')->get() as $cart) {
            $products[] = $cart->product()->with('images')->first();
            $sumTotal += optional($cart->product()->with('images')->first())->base_price;
        }

        $data = [
            'id' => $this->id,
            'innerId' => $this->inner_id,
            'status' => optional($this->status)->name,
            'payment' => PaymentMethod::where('id', $this->payment_method_id)->first(),
            'deliveryData' => new DeliveryMethodResource(DeliveryMethod::where('id', $this->delivery_method_id)->first()),
            'productsCount' => $this->carts_count,
            'sumTotal' => $sumTotal . ' ₽',
            'test' => $this->total_sum,
            'products' => OrderProductResource::collection($products),
        ];

        return $data;
    }
}
