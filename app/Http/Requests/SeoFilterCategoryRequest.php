<?php

namespace App\Http\Requests;

class SeoFilterCategoryRequest extends ApiRequest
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
                'query.categoryId' => 'required|exists:categories_categories,id',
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
                'query.categoryId.required' => 'categoryId is required',
                'query.categoryId.exists' => 'Category with this categoryId was not found',
            ]
        );
    }
}
