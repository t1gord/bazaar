<?php

namespace App\Http\Resources;

use App\Models\MainSlider;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

/**
 * @mixin MainSlider
 */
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
        return [
            'id' => $this->id,
            'header' => $this->header,
            'image' => $this->image ? Storage::url($this->image) : null,
            'imageMobile' => $this->image_mobile ? Storage::url($this->image_mobile) : null,
            'link' => $this->link,
            'tag' => $this->subheader,
        ];
    }
}
