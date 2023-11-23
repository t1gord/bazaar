<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;

class EmailVerificationRequest extends ApiRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'query.userId' => 'required_without:query.code|numeric|exists:users,id',
            'query.code' => 'required_without:query.userId|string',
        ];
    }
}
