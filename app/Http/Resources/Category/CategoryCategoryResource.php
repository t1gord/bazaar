<?php

namespace App\Http\Resources\Category;

use App\Helpers\Api\CatalogHelper;
use App\Helpers\Api\CheckPick;
use App\Http\Resources\MediaResource;
use App\Models\SeoFilterCategory;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryCategoryResource extends JsonResource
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

        $data = [
            'id' => $this->when(
                CheckPick::resource($pick, 'id', $invertPick),
                $this->id
            ),
            'title' => $this->when(
                CheckPick::resource($pick, 'title', $invertPick),
                $this->name
            ),
            'code' => $this->when(
                CheckPick::resource($pick, 'code', $invertPick),
                $this->seo_url
            ),
            'productsCount' => $this->when(
                CheckPick::resource($pick, 'productsCount', $invertPick),
                CatalogHelper::getProductsCount($this->id)
            ),
            'parentId' => $this->when(
                CheckPick::resource($pick, 'parentId', $invertPick),
                $this->parent_id
            ),
            'images' => MediaResource::collection($this->whenLoaded('images')),
            'menuIcon' => $this->when(
                CheckPick::resource($pick, 'menuIcon', $invertPick),
                ($this->menu_icon) ? '/storage/' . $this->menu_icon : null
            ),
            'filterTypes' => TypeMenuFilterCategoryResource::collection(
                SeoFilterCategory::where('category_id', $this->id)
                    ->where('filter_type', '!=', null)
                    ->select('filter_type')->distinct()->get()
            ),
//            'breadcrumbs' => $this->when(
//                CheckPick::resource($pick, 'breadcrumbs', $invertPick),
//                CatalogHelper::breadcrumbs($this->id)
//            ),
            'url' => $this->when(
                CheckPick::resource($pick, 'url', $invertPick),
                optional($this->url)->url
            ),
            'subCategories' => $this->when(
                CheckPick::resource($pick, 'subCategories', $invertPick),
                CategoryCategoryResource::collection($this->children)
            ),
        ];

        return $data;
    }
}
