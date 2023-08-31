<?php

namespace App\Http\Resources\Category;

use App\Helpers\Api\CatalogHelper;
use App\Helpers\Api\CheckPick;
use App\Http\Resources\MediaResource;
use App\Http\Resources\Product\CategoryProductResource;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {

        $additional = $request->input('additional', false);

        $pick = $request->input('pick', false);

        $invertPick = $additional['invertPick'] ?? false;

        $url = optional($this->url)->url;

        $data = [
            'id' => $this->when(
                CheckPick::resource($pick, 'id', $invertPick),
                $this->id
            ),
            'title' => $this->when(
                CheckPick::resource($pick, 'title', $invertPick),
                $this->name
            ),
            'description' => $this->when(
                CheckPick::resource($pick, 'description', $invertPick),
                $this->description
            ),
            'code' => $this->when(
                CheckPick::resource($pick, 'code', $invertPick),
                $this->seo_url
            ),
            'productsCount' => $this->when(
                CheckPick::resource($pick, 'productsCount', $invertPick),
                CatalogHelper::getProductsCount($this->id)
            ),
            'colorsCount' => $this->when(
                CheckPick::resource($pick, 'colorsCount', $invertPick),
                $this->products_with_color_count
            ),
            'seoTitle' => $this->when(
                CheckPick::resource($pick, 'seoTitle', $invertPick),
                $this->seo_title
            ),
            'seoDescription' => $this->when(
                CheckPick::resource($pick, 'seoDescription', $invertPick),
                $this->seo_description
            ),
            'seoKeywords' => $this->when(
                CheckPick::resource($pick, 'seoKeywords', $invertPick),
                $this->seo_keywords
            ),
            'seoFilters' => $this->when(
                CheckPick::resource($pick, 'seoFilters', $invertPick),
                FilterLinksCategoryResource::collection($this->seoFilters)
            ),
            'parentId' => $this->when(
                CheckPick::resource($pick, 'parentId', $invertPick),
                $this->parent_id
            ),
            'images' => MediaResource::collection($this->whenLoaded('images')),
//            'categories' => CategoryResource::collection($this->whenLoaded('descendants')),
            'menuIcon' => $this->when(
                CheckPick::resource($pick, 'menuIcon', $invertPick),
                $this->menu_icon
            ),
            'breadcrumbs' => $this->when(
                CheckPick::resource($pick, 'breadcrumbs', $invertPick),
                CatalogHelper::breadcrumbs($url, $this->id)
            ),
            'url' => $this->when(
                CheckPick::resource($pick, 'url', $invertPick),
                $url
            )
        ];

        return $data;
    }

}
