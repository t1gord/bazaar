<?php

namespace App\Http\Requests;

use App\Helpers\Constants\ErrorCode;
use Illuminate\Foundation\Http\FormRequest;

class SiteSettingRequest extends ApiRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    /**
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'query.id' => 'numeric|exists:cities,id',
        ];
    }

    /**
     * @return array|string[]
     */
    public function messages(): array
    {
        return array_merge(
            parent::messages(),
            [
                'query.id.exists' => 'City with this id was not found',
                'query.id.numeric' => [
                    'code' => ErrorCode::Type,
                    'message' => 'id field must be a numeric type'
                ],

            ]
        );
    }
}
