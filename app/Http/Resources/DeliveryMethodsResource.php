<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DeliveryMethodsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'delivery' => $this->delivery,
            'city' => $this->city,
            'street' => $this->street,
            'house' => $this->house,
            'flat' => $this->flat,
            'comment' => $this->comment,
            'user_name' => $this->user_name,
            'user_phone' => $this->user_phone,
            'user_email' => $this->user_email,
            'user_inn' => $this->user_inn,
            'issuing_point_id' => $this->issuing_point_id,
        ];

//        return $data;
    }
}
