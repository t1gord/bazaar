<?php

namespace App\Http\Requests;

use App\Helpers\Constants\ErrorCode;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

class AuthRequest extends ApiRequest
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
                'query.login' => 'required|string',
                'query.password' => 'required|string',
                'query.cookieCart' => 'array',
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
                'query.login.string' => ['code' => ErrorCode::Type, 'message' => 'login field must be a string type'],
                'query.password.required' => 'password is required',
                'query.password.string' => ['code' => ErrorCode::Type, 'message' => 'password field must be a string type'],
            ]
        );
    }
}
