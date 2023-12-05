<?php

namespace App\Http\Requests;

use App\Enums\UserTypeEnum;
use App\Helpers\Constants\ErrorCode;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class UpdateUserRequest extends ApiRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        $request = $this->request->all();
        $userId = $request['query']['userId'] ?? null;

        return array_merge(
            parent::rules(),
            [
                'query.userId' => 'required|numeric|exists:users,id',
                'query.data' => 'required|array',
                'query.data.name' => 'sometimes|string|max:255',
                'query.data.phone' => [
                    'sometimes',
                    'digits:11',
                    Rule::unique('users', 'phone_number')->ignore($userId)
                ],
                'query.data.email' => [
                    'sometimes',
                    'email',
                    'string',
                    Rule::unique('users', 'email')->whereNotNull('email_verified_at')->ignore($userId),
                ],
                'query.data.inn' => 'sometimes|string|size:10',
                'query.data.type' => [
                    'sometimes',
                    'string',
                    new Enum(UserTypeEnum::class)
                ],
                'query.data.city' => 'sometimes|numeric|exists:cities,id',
                'query.deleteAvatar' => 'sometimes|boolean',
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
                'query.userId.required' => 'userId field is required',
                'query.userId.exists' => 'User with this userId was not found',
                'query.userId.numeric' => [
                    'code' => ErrorCode::Type,
                    'message' => 'userId field must be a numeric type'
                ],
                'query.data.required' => 'data field is required',
                'query.data.array' => [
                    'code' => ErrorCode::Type,
                    'message' => 'data field must be a array type'
                ],
                'query.deleteAvatar.boolean' => [
                    'code' => ErrorCode::Type,
                    'message' => 'deleteAvatar field must be a boolean type'
                ],
                Enum::class => [
                    'query.data.type' => [
                        'code' => ErrorCode::Unexpected, 'message' => 'unexpected value of type'
                    ],
                ],
            ]
        );
    }
}
