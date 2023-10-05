<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;

class CheckAuthRequest extends ApiRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'jwt' => 'required',
            'jwt.primary' => 'required',
        ];
    }

    /**
     * @return string[]
     */
    public function messages(): array
    {
        return [
            'jwt' => 'jwt is required',
            'jwt.primary' => 'primary field is required',
        ];
    }
}
