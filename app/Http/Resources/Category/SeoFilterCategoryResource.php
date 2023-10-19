<?php

namespace App\Http\Resources\Category;

use AllowDynamicProperties;
use App\Helpers\Api\CatalogHelper;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use stdClass;

#[AllowDynamicProperties] class SeoFilterCategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Category|stdClass $this */

        $url = optional($this->url)->url;

        return [
            'id' => $this->id,
            'title' => $this->name,
            'code' => $this->seo_url,
            'url' => $url,
            'seoTitle' => $this->seo_title,
            'seoKeywords' => $this->seo_keywords,
            'seoDescription' => $this->seo_description,
            'description' => $this->description,
            'menuIcon' => ($this->menu_icon) ? '/storage/' . $this->menu_icon : null,
            'breadcrumbs' => CatalogHelper::breadcrumbs($this->id, $url, true),
            'productsCount' => $this->productsCount
        ];
    }
}
