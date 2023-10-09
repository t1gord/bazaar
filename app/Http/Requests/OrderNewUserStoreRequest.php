<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;

class OrderNewUserStoreRequest extends ApiRequest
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
                'query.user' => 'required',
                'query.cart' => 'required',
                'query.favorite' => 'required',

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
                'query.user.required' => 'user field is required',
                'query.cart.required' => 'user field is required',
                'query.cart.favorite' => 'user field is required',

            ]
        );
    }
}
