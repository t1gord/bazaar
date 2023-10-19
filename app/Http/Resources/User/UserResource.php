<?php

namespace App\Http\Resources\User;

use App\Http\Resources\MediaResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var User $this */
        
        return [
            'id' =>  $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone_number,
            'avatar' => new MediaResource($this->avatar->first()),
            'type' => ($this->type) ? 'business' : 'private',
            'activeOrders' => $this->orders()->where('status_id', 4)->count(),
            'notifications' => $this->notifications()->doesntHave('readByUsers')->count()
        ];
    }
}
