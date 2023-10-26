<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\SiteSettingRequest;
use App\Models\City;
use App\Models\Requisite;
use App\Models\SiteSettings;
use Illuminate\Http\JsonResponse;

class SiteSettingsController extends ApiController
{
    /**
     * @param SiteSettingRequest $request
     * @return JsonResponse
     */
    public function getSiteSettings(SiteSettingRequest $request): JsonResponse
    {
        $selectedCity = $request->input('query.city');

        $siteSettings = SiteSettings::first();

        if ($selectedCity) {
            $cityData = City::where('name', $selectedCity)->first();
            if ($cityData) {
                $siteSettings->fill([
                    'address' => $cityData->address,
                    'phone' => $cityData->phone,
                    'email' => $cityData->email,
                    'work_time' => $cityData->work_mode,
                ]);
            }
        }

        $requisite = Requisite::first();

        $response = [
            'settings' => $siteSettings,
            'requisites' => $requisite,
        ];

        return $this->sendResponse($response);
    }
}
