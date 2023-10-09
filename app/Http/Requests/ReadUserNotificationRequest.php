<?php

namespace App\Http\Requests;

use App\Helpers\Constants\ErrorCode;
use Illuminate\Contracts\Validation\ValidationRule;

class ReadUserNotificationRequest extends ApiRequest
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
                'query.userId' => 'required|numeric|exists:users,id',
                'query.id' => 'required|numeric|exists:user_notifications,id',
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
                'query.userId.required' => 'userId is required',
                'query.userId.exists' => 'User with this userId was not found',
                'query.userId.numeric' => ['code' => ErrorCode::Type, 'message' => 'userId field must be a numeric type'],
                'query.id.required' => 'notifications id is required',
                'query.id.exists' => 'Notification with this id was not found',
                'query.id.numeric' => ['code' => ErrorCode::Type, 'message' => 'id field must be a numeric type'],
            ]
        );
    }
}
