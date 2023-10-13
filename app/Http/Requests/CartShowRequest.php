<?php

namespace App\Http\Requests;

class CartShowRequest extends ApiRequest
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
        ];
    }
}
