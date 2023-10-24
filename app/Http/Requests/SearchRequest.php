<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;

class SearchRequest extends ApiRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'query.q' => 'required|string',
            'query.productsFilter' => 'array:radio,checkbox,range,switch',
            'additional.orderBy' => 'string',
            'additional.limit' => 'numeric',
            'additional.page' => 'numeric',
        ];
    }
}
