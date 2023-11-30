<?php

namespace App\Http\Resources\Category;

use App\Helpers\Api\CatalogHelper;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Category
 */
class ProductCategoryResource extends JsonResource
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
            'title' => $this->name,
            'code' => $this->seo_url,
            'colorsCount' => $this->products_with_color_count,
            'breadcrumbs' => CatalogHelper::breadcrumbs(categoryId: $this->id, url: $this->url)
        ];
    }
}
