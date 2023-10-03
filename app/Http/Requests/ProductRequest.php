<?php

namespace App\Http\Requests;

class ProductRequest extends ApiRequest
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
                'query.id' => 'required_without:query.chainUrl|exists:products_products,id',
                'query.chainUrl' => 'required_without:query.id|exists:urls,url',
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
                'query.id.exists' => ['code' => 'exists', 'message' => 'Product with this id was not found'],
                'query.chainUrl.required' => 'id is required',
                'query.chainUrl.exists' => 'this url was not found in database',
            ]
        );
    }
}
