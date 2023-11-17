<?php

namespace App\Http\Resources;

use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin City
 */
class CityResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->slug,
            'priority' => $this->priority,
        ];


        if ($request->has('query.id') || $request->has('query.code')) {
            $data['phone'] = $this->phone;
            $data['email'] = $this->email;
            $data['address'] = $this->address;
            $data['workMode'] = $this->work_mode;
            $data['latitude'] = $this->latitude;
            $data['longitude'] = $this->longitude;
        }

        return $data;
    }
}
