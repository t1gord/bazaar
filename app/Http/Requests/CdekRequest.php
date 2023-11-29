<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;

class CdekRequest extends ApiRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return array_merge(
            parent::rules(),
            [
                'query.countryCode' => 'sometimes|string',
                'query.regionCode' => 'sometimes|numeric',
                'query.cityName' => 'sometimes|string',
                'query.cityCodes' => 'sometimes|array',
                'query.postalCode' => 'sometimes|numeric',
                'query.fromCityCode' => 'sometimes|numeric',
                'query.toCityCode' => 'sometimes|numeric',
                'query.uuid' => 'sometimes|numeric',
                'query.id' => 'sometimes|numeric',
                'query.all' => 'sometimes|boolean',
                'query.code' => 'sometimes|string',
            ]
        );
    }
}
