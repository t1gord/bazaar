<?php

namespace App\Http\Resources;

use App\Models\StaticPage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StaticPageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var StaticPage $this */
        return [
            'id' => $this->id,
            'title' => $this->title,
            'data' => $this->data,
            'code' => $this->code,
            'seo_title' => $this->seo_title,
            'seo_description' => $this->seo_description,
            'seo_keywords' => $this->seo_keywords,

        ];
    }
}
