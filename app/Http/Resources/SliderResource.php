<?php

namespace App\Http\Resources;

use App\Models\MainSlider;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SliderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var MainSlider $this */
        return [
            'id' => $this->id,
            'header' => $this->header,
            'image' => $this->image,
            'imageMobile' => $this->image_mobile,
            'link' => $this->link,
            'tag' => $this->subheader,
        ];
    }
}
