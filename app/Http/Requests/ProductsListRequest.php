<?php

namespace App\Http\Requests;

use App\Helpers\Constants\ErrorCode;
use Illuminate\Validation\Rule;

class ProductsListRequest extends ApiRequest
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
                'query.listId' => 'required|array',
                'query.*.listId' => [
                    Rule::exists('products_products')
                ],
                'query.productsFilter' => 'array:radio,checkbox,range,switch',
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
                'query.listId.required' => 'listId is required',
                'query.*.listId.exists' => 'Product with this id was not found',
                'query.listId.array' => ['code' => ErrorCode::Type, 'message' => 'listId field must be a array type'],
            ]
        );
    }
}
