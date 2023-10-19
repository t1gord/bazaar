<?php

namespace App\Http\Resources\User;

use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserSubscriptionsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Subscription $this */
        
        return [
            'id' => $this->id,
            'name' => $this->name,
            'signed' => $this->isSigned($request->input('query.userId'))
        ];

    }
}
