<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;

class FavoriteGetRequest extends ApiRequest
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
                'query.productsFilter' => 'array:radio,checkbox,range,switch',
                'additional' => 'array',
                'additional.limit' => 'numeric',
                'additional.page' => 'numeric',
                'additional.orderBy' => 'string',
            ]
        );
    }
}
