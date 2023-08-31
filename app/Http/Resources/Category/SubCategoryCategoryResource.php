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
            'productsCount' => $this->products_count,
            'colorsCount' => $this->products_with_color_count,
//            'productsCount' => CatalogHelper::getProductsCount($this->id),
            'parentId' => $this->parent_id,
        ];

        return $data;
    }
}
