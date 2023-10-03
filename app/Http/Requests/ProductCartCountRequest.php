<?php

namespace App\Http\Requests;

class ProductCartCountRequest extends ApiRequest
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
                'query.id' => 'required|exists:products_products,id',
                'query.userId' => 'required|exists:users,id',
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
                'query.userId.required' => 'userId is required',
                'query.userId.exists' => 'User with this userId was not found',
            ]
        );
    }
}
