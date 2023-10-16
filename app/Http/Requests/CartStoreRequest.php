<?php

namespace App\Http\Requests;

class CartStoreRequest extends ApiRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'query.userId' => 'required|numeric|exists:users,id',
            'query.cartId' => 'numeric|exists:carts,id',
            'query.productId' => 'required|numeric|exists:products_products,id',
            'query.quantity' => 'required|numeric|min:0',
        ];
    }
}
