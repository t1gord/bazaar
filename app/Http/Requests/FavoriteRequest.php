<?php

namespace App\Http\Requests;

use App\Helpers\Constants\ErrorCode;
use Illuminate\Contracts\Validation\ValidationRule;

class FavoriteRequest extends ApiRequest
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
                'query.productId' => 'required|numeric|exists:products_products,id',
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
                'query.productId.required' => 'productId field is required',
                'query.productId.exists' => 'Product with this productId was not found',
                'query.productId.numeric' => [
                    'code' => ErrorCode::Type,
                    'message' => 'productId field must be a numeric type'
                ],
            ]
        );
    }
}
