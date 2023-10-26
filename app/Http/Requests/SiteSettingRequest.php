<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SiteSettingRequest extends ApiRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    /**
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'query.city'=> 'string|max:255|exists:cities,name'
        ];
    }

    /**
     * @return array|string[]
     */
    public function messages(): array
    {
        return array_merge(
            parent::messages(),
            [
                'query.city.exists' => 'City with this name was not found'

            ]
        );
    }
}
