<?php

namespace App\Http\Requests;

use App\Helpers\Constants\ErrorCode;
use App\Enums\UserTypeEnum;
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
            ]
        );
    }
}
