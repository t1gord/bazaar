<?php

namespace App\Http\Resources\Product;

use App\Helpers\Api\CatalogHelper;
use App\Http\Resources\MediaResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Product
 */
class OrderProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        return [
            "id" => $this->id,
            "code" => $this->seo_url,
            "title" => $this->name,
            'article' => CatalogHelper::getProductArticle($this->id),
            'images' => MediaResource::collection($this->images),
            'url' => optional($this->url)->url,
            'basePrice' => $this->base_price,
            'prices' => $this->volume_discount_prices,
            'salePrice' => optional($this->salePrice)->discount,
            'quantity' => $this->orderedCarts?->first()?->quantity,
        ];
    }
}
