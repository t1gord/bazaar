<?php

namespace App\Http\Resources\Category;

use App\Helpers\Api\CatalogHelper;
use App\Helpers\Api\CheckPick;
use App\Http\Resources\MediaResource;
use App\Models\Category;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Category
 */
class CategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {
        $additional = $request->input('additional');

        $pick = $request->input('pick');

        $invertPick = $additional['invertPick'] ?? false;

        $url = optional($this->url)->url;

        return [
            'id' => $this->when(
                CheckPick::resource('id', $pick, $invertPick),
                $this->id
            ),
            'title' => $this->when(
                CheckPick::resource('title', $pick, $invertPick),
                $this->name
            ),
            'description' => $this->when(
                CheckPick::resource('description', $pick, $invertPick),
                $this->description
            ),
            'code' => $this->when(
                CheckPick::resource('code', $pick, $invertPick),
                $this->seo_url
            ),
            'productsCount' => $this->when(
                CheckPick::resource('productsCount', $pick, $invertPick),
                CatalogHelper::getProductsCount($this->resource)
            ),
            'colorsCount' => $this->when(
                CheckPick::resource('colorsCount', $pick, $invertPick),
                $this->products_with_color_count
            ),
            'seoTitle' => $this->when(
                CheckPick::resource('seoTitle', $pick, $invertPick),
                $this->seo_title
            ),
            'seoDescription' => $this->when(
                CheckPick::resource('seoDescription', $pick, $invertPick),
                $this->seo_description
            ),
            'seoKeywords' => $this->when(
                CheckPick::resource('seoKeywords', $pick, $invertPick),
                $this->seo_keywords
            ),
            'seoFilters' => $this->when(
                CheckPick::resource('seoFilters', $pick, $invertPick),
                FilterLinksCategoryResource::collection($this->seoFilters)
            ),
            'parentId' => $this->when(
                CheckPick::resource('parentId', $pick, $invertPick),
                $this->parent_id
            ),
            'images' => MediaResource::collection($this->whenLoaded('images')),
            'menuIcon' => $this->when(
                CheckPick::resource('menuIcon', $pick, $invertPick),
                $this->menu_icon ? \Storage::url($this->menu_icon) : null
            ),
            'breadcrumbs' => $this->when(
                CheckPick::resource('breadcrumbs', $pick, $invertPick),
                CatalogHelper::breadcrumbs(categoryId: $this->id, url: $url)
            ),
            'url' => $this->when(
                CheckPick::resource('url', $pick, $invertPick),
                $url
            )
        ];
    }

}
