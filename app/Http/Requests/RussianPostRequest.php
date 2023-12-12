<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;

class RussianPostRequest extends ApiRequest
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
                'query.postalCode' => 'sometimes|numeric',
                'query.CityName' => 'sometimes|string',
                'query.address' => 'sometimes|string',
                'query.trackId' => 'sometimes|string',
                'query.from' => 'sometimes|numeric',
                'query.to' => 'sometimes|numeric',
            ]
        );
    }
}
