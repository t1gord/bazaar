<?php

namespace App\Http\Requests;

use App\Helpers\Constants\ErrorCode;
use Illuminate\Contracts\Validation\ValidationRule;

class DeliveryMethodShowRequest extends ApiRequest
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
                'query.id' => 'required|numeric|exists:delivery_methods,id'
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
                'query.id.required' => 'id is required',
                'query.id.exists' => 'Delivery method with this id was not found',
                'query.id.numeric' => ['code' => ErrorCode::Type, 'message' => 'id field must be a numeric type'],
            ]
        );
    }
}
