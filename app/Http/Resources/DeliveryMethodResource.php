<?php

namespace App\Http\Resources;

use App\Models\DeliveryMethod;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin DeliveryMethod
 */
class DeliveryMethodResource extends JsonResource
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
            'delivery' => [
                'id' => $this->delivery->id,
                'type' => $this->delivery->type,
                'logo' => $this->delivery?->logo ? \Storage::url($this->delivery->logo) : null,
                'title' => $this->delivery->name
            ],
            'city' => $this->city,
            'street' => $this->street,
            'house' => $this->house,
            'flat' => $this->flat,
            'comment' => $this->comment,
            'userName' => $this->user_name,
            'userPhone' => $this->user_phone,
            'userEmail' => $this->user_email,
            'userInn' => $this->user_inn,
            'postalCode' => $this->postal_code,
            'pickupPointId' => $this->issuing_point_id,
            'type' => ($this->type) ?? 'private',
            'default' => $this->default
        ];
    }
}
