<?php

namespace App\Http\Resources\Category;

use App\Helpers\Api\CatalogHelper;
use App\Helpers\Api\CheckPick;
use App\Http\Resources\MediaResource;
use App\Models\Category;
use App\Models\SeoFilterCategory;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Category
 */
class CategoryCategoryResource extends JsonResource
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

        return [
            'id' => $this->when(
                CheckPick::resource('id', $pick, $invertPick),
                $this->id
            ),
            'sort' => $this->when(
                CheckPick::resource('sort', $pick, $invertPick),
                $this->sort
            ),
            'title' => $this->when(
                CheckPick::resource('title', $pick, $invertPick),
                $this->name
            ),
            'code' => $this->when(
                CheckPick::resource('code', $pick, $invertPick),
                $this->seo_url
            ),
            'productsCount' => $this->when(
                CheckPick::resource('productsCount', $pick, $invertPick),
                CatalogHelper::getProductsCount($this->resource)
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
            'filterTypes' => TypeMenuFilterCategoryResource::collection(
                SeoFilterCategory::where('category_id', $this->id)
                    ->whereNotNull('filter_type')
                    ->select('filter_type')->distinct()->get()
            ),
            'url' => $this->when(
                CheckPick::resource('url', $pick, $invertPick),
                optional($this->url)->url
            ),
            'subCategories' => $this->when(
                CheckPick::resource('subCategories', $pick, $invertPick),
                CategoryCategoryResource::collection($this->children)
            ),
        ];
    }
}
