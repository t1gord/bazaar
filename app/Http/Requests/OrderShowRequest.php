<?php

namespace App\Http\Requests;

use App\Helpers\Constants\ErrorCode;
use Illuminate\Contracts\Validation\ValidationRule;

class OrderShowRequest extends ApiRequest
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
                'query.id' => 'required|numeric|exists:orders,id'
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
                'query.id.required' => 'id field is required',
                'query.id.exists' => 'Order with this id was not found',
                'query.id.numeric' => [
                    'code' => ErrorCode::Type,
                    'message' => 'id field must be a numeric type'
                ],
            ]
        );
    }
}
