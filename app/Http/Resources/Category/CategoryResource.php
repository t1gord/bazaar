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
        $orderBy = $additional['orderBy'] ?? false;

        $pick = $request->input('pick', false);
        $pickCategories = $pick['categories'] ?? false;

        $invertPick = $additional['invertPick'] ?? false;

        $products = CategoryProductResource::collection($this->whenLoaded('products'));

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
                $this->products_count
            ),
            'filters' => $this->when(
                CheckPick::resource($pick, 'filters', $invertPick),
                CatalogHelper::getCategoryFilters($products)
            ),
            'seo_title' => $this->when(
                CheckPick::resource($pick, 'seo_title', $invertPick),
                $this->seo_title
            ),
            'seo_description' => $this->when(
                CheckPick::resource($pick, 'seo_description', $invertPick),
                $this->seo_description
            ),
            'seo_keywords' => $this->when(
                CheckPick::resource($pick, 'seo_keywords', $invertPick),
                $this->seo_keywords
            ),
            'seo_filters' => $this->when(
                CheckPick::resource($pick, 'seo_keywords', $invertPick),
                FilterLinksCategoryResource::collection($this->seoFilters)
            ),
            'parent_id' => $this->when(
                CheckPick::resource($pick, 'parent_id', $invertPick),
                $this->parent_id
            ),
            'images' => MediaResource::collection($this->whenLoaded('images')),
//            'categories' => CategoryResource::collection($this->whenLoaded('descendants')),
            'menu_icon' => $this->when(
                CheckPick::resource($pick, 'menu_icon', $invertPick),
                $this->menu_icon
            ),
            'breadcrumbs' => $this->when(
                CheckPick::resource($pick, 'seo_keywords', $invertPick),
                CatalogHelper::breadcrumbs($this->id)
            )
        ];

        if ($orderBy and ($pick and !$pickCategories)) {
            $data['products'] = CatalogHelper::setSortBy(
                $products,
                $additional['orderBy']
            );
        } else {
            $data['products'] = $products;
        }

        return $data;
    }

}
