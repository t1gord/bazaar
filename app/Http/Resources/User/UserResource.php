<?php

namespace App\Http\Resources\User;

use App\Enums\UserPropertyNameEnum;
use App\Http\Resources\CityResource;
use App\Http\Resources\MediaResource;
use App\Models\City;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin User
 */
class UserResource extends JsonResource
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
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone_number,
            'avatar' => new MediaResource($this->avatar->first()),
            'type' => ($this->type) ? 'business' : 'private',
            'cartCount' => $this->carts->count(),
            'favoriteCount' => $this->favorite->count(),
            'activeOrders' => $this->orders()->where('status_id', 4)->count(),
            'notifications' => $this->countNoReadNotifications(),
            'emailVerified' => !is_null($this->email_verified_at),
            'city' => new CityResource(City::find(
                intval($this->properties()->where('name', UserPropertyNameEnum::CITY)->first()?->value)
            )),
            'inn' => $this->properties()->where('name', UserPropertyNameEnum::INN)->first()?->value,
        ];
    }
}
