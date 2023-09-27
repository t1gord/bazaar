<?php

namespace App\Http\Resources\Category;

use App\Helpers\Api\CatalogHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubCategoryCategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        $data = [
            'id' => $this->id,
            'title' => $this->name,
            'code' => $this->seo_url,
            'productsCount' => CatalogHelper::getProductsCount($this),
            'colorsCount' => $this->products_with_color_count,
            'parentId' => $this->parent_id,
        ];

        return $data;
    }
}
