<?php

namespace App\Http\Requests;

use App\Helpers\Constants\ErrorCode;
use Illuminate\Contracts\Validation\ValidationRule;

class ProductCartCountRequest extends ApiRequest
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
                'query.id' => 'required|numeric|exists:products_products,id',
                'query.userId' => 'required|numeric|exists:users,id',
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
                'query.id.exists' => 'Product with this id was not found',
                'query.id.numeric' => ['code' => ErrorCode::Type, 'message' => 'id field must be a numeric type'],
                'query.userId.required' => 'userId is required',
                'query.userId.exists' => 'User with this userId was not found',
                'query.userId.numeric' => ['code' => ErrorCode::Type, 'message' => 'userId field must be a numeric type'],
            ]
        );
    }
}
