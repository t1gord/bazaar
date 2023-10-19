<?php

namespace App\Http\Resources\Attribute;

use App\Models\Attribute;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttributeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Attribute $this */
        return [
            'name' => $this->name,
            'filterable' => $this->filterable,
            'active' => $this->active
        ];
    }
}
