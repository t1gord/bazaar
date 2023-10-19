<?php

namespace App\Http\Resources;

use App\Models\StaticBlock;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StaticBlockResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var StaticBlock $this */
        return [
            'id' => $this->id,
            'title' => $this->title,
            'data' => $this->data,
            'code' => $this->code
        ];
    }
}
