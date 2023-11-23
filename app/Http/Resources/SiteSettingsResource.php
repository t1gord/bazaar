<?php

namespace App\Http\Resources;

use App\Models\SiteSettings;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin SiteSettings
 */
class SiteSettingsResource extends JsonResource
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
            'slogan' => $this->slogan,
            'title' => $this->title,
            'description' => $this->description,
            'phone' => $this->phone,
            'email' => $this->email,
            'address' => $this->address,
            'workTime' => $this->work_time,
            'logo' => $this->logo,
            'favicon' => $this->favicon,
            'copyright' => $this->copyright,
            'currency' => config('constants.currency'),
            'minDeliveryPrice' => $this->min_delivery_price,
            'minCountBuy' => $this->min_count_buy,
            'maxShippingTime' => $this->max_shipping_time,
        ];
    }
}
