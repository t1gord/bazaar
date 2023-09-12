<?php

namespace App\Http\Resources\User;

use App\Http\Resources\Category\ProductCategoryResource;
use App\Http\Resources\DeliveryMethodResource;
use App\Http\Resources\Product\CartProductResource;
use App\Http\Resources\Product\OrderProductResource;
use App\Models\DeliveryMethod;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderListResource extends JsonResource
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
            $product = $cart->product()->with('images')->first();
            $products[] = $product;

            $salePrice =

            $sumTotal += optional($product)->base_price;
        }

        $data = [
            'id' => $this->id,
            'innerId' => $this->inner_id,
            'status' => optional($this->status)->name,
            'deliveryData' => new DeliveryMethodResource(DeliveryMethod::where('id', $this->delivery_method_id)->first()),
            'productsCount' => $this->carts_count,
            'sumTotal' => $sumTotal . ' ₽',
            'products' => OrderProductResource::collection($products),
        ];

        return $data;
    }
}
