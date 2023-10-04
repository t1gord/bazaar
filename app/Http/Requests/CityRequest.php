<?php

namespace App\Http\Requests;

class CityRequest extends ApiRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return array_merge(
            parent::rules(),
            [
                'query.id' => 'required_without_all:query.code,query.all|numeric|exists:cities,id',
                'query.code' => 'required_without_all:query.id,query.all|string|exists:cities,slug',
                'query.all' => 'required_without_all:query.id,query.code|boolean',
            ]
        );
    }

    /**
     * @return string[]
     */
    public function messages(): array
    {
        return array_merge(
            parent::messages(),
            [
                'query.id.exists' => 'City with this id was not found',
                'query.code.exists' => 'City with this code was not found',
            ]
        );
    }
}
