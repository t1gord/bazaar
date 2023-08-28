<?php

namespace App\Http\Resources\Product;

use App\Helpers\Api\CatalogHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductUrlsResource extends JsonResource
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
            'breadcrumbs' => CatalogHelper::breadcrumbs(optional($this->categories()->first())->id, product: true)
        ];
    }
}
