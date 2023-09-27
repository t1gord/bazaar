<?php

namespace App\Http\Requests;

class CategoryRequest extends ApiRequest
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
                'query.id' => 'required_without:query.chainUrl|exists:categories_categories,id',
                'query.chainUrl' => 'required_without:query.id',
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
                'query.userId.required' => 'id is required',
                'query.userId.exists' => 'Category with this id was not found',
                'query.chainUrl.required' => 'id is required',
            ]
        );
    }
}
