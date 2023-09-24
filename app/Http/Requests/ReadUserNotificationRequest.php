<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReadUserNotificationRequest extends ApiRequest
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
                'query.userId' => 'required|exists:users,id',
                'query.id' => 'required|exists:user_notifications,id',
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
                'query.id.required' => 'notifications id is required',
                'query.id.exists' => 'Notification with this id was not found',
            ]
        );
    }
}
