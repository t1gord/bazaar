<?php

namespace App\Http\Resources\Product;

use App\Helpers\Api\CheckPick;
use App\Http\Resources\Attribute\ProductAttributeResource;
use App\Http\Resources\MediaResource;
use App\Models\Attribute;
use App\Models\ProductAttribute;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->seo_url,
            'title' => $this->name,
            'isFavorite' => function () {
                $attribute = ProductAttribute::where('product_id', $this->id)
                    ->where('attribute_id', Attribute::where('name', 'Цвет')
                        ->where('active', true)
                        ->pluck('id')
                        ->first()
                    )
                    ->with('attributeValue')
                    ->first();
                if ($attribute)
                    return $attribute->attributeValue->value;

                return '';
            },
            'props' => ProductAttributeResource::collection($this->attributes),
            'basePrice' => $this->base_price,
            'prices' => $this->volume_discount_prices,
            'valueType' => '₽',
            'images' => MediaResource::collection($this->images)
        ];
    }
}
