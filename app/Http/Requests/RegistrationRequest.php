<?php

namespace App\Http\Requests;

use App\Helpers\Constants\ErrorCode;
use App\Enums\UserType;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rules\Enum;

class RegistrationRequest extends ApiRequest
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
                'query.phone' => 'required|digits:11|unique:users,phone_number',
                'query.smsCode' => 'digits:4',
                'query.email' => 'email|string',
                'query.name' => 'string|max:255',
                'query.type' => [
                    'string',
                    new Enum(UserType::class)
                ],
                'query.inn' => 'string|size:10'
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
                'query.phone.required' => 'phone field is required',
                'query.phone.unique' => 'User with this phone already exists',
                'query.phone.digits' => ['code' => ErrorCode::Size, 'message' => 'phone field must contain 11 digits'],
                'query.smsCode.digits' => ['code' => ErrorCode::Size, 'message' => 'smsCode field must contain 4 digits'],
                'query.email.email' => ['code' => ErrorCode::Valid, 'message' => 'The email field must be a valid email address.'],
                'query.email.string' => ['code' => ErrorCode::Type, 'message' => 'email field must be a string type'],
                'query.name.string' => ['code' => ErrorCode::Type, 'message' => 'name field must be a string type'],
                'query.name.max' => ['code' => ErrorCode::Size, 'message' => 'The name field must not be greater than 255 characters'],
                'query.type.string' => ['code' => ErrorCode::Type, 'message' => 'type field must be a string type'],
                Enum::class => [
                    'query.type' => [
                        'code' => ErrorCode::Unexpected, 'message' => 'unexpected value of type'
                    ],
                ],
            ]
        );
    }
}
