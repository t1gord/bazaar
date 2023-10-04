<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class AuthRequest extends ApiRequest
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
                'query.login' => 'required|string',
                'query.password' => 'required|string',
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
                'query.login.required' => 'login is required',
                'query.login.string' => ['code' => 'unexpected', 'message' => 'unexpected value of type'],
                'query.password.required' => 'password is required',
                'query.password.string' => ['code' => 'unexpected', 'message' => 'unexpected value of type'],
            ]
        );
    }
}
