<?php

namespace App\Http\Resources\Product;

use App\Helpers\Api\CatalogHelper;
use App\Http\Resources\MediaResource;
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
        $query = $request->input('query', false);
        $userId = $query['userId'] ?? ($query['sessionId'] ?? false);

        return [
            'id' => $this->id,
            'code' => $this->seo_url,
            'title' => $this->name,
            'inStock' => true,
            'isFavorite' => ($userId and $this->favoriteForUsers()->pluck('id')->contains($userId)),
            'basePrice' => $this->base_price,
            'prices' => $this->volume_discount_prices,
            'salePrice' => optional($this->salePrice)->discount,
            'valueType' => '₽',
            'images' => MediaResource::collection($this->images),
            'breadcrumbs' => CatalogHelper::breadcrumbs($this->categories->first()->id, product: true)
        ];
    }
}
