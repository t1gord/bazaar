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
        $selectedCity = $request->input('query.id');

        $siteSettings = SiteSettings::first();

        if ($selectedCity) {
            $cityData = City::where('id', $selectedCity)->first();
            if ($cityData) {
                $siteSettings->fill([
                    'address' => $cityData->address ?? null,
                    'phone' => $cityData->phone ?? null,
                    'email' => $cityData->email ?? null,
                    'work_time' => $cityData->work_mode ?? null,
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
