<?php

namespace App\Http\Requests;

class UserRestorePassRequest extends ApiRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'query.login' => 'required|string'
        ];
    }
}
