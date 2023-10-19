<?php

namespace App\Http\Resources\Category;

use App\Helpers\Api\CatalogHelper;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductCategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Category $this */
        
        return [
            'id' => $this->id,
            'title' => $this->name,
            'code' => $this->seo_url,
            'colorsCount' => $this->products_with_color_count,
            'breadcrumbs' => CatalogHelper::breadcrumbs($this->id, optional($this->url)->url)
        ];
    }
}
