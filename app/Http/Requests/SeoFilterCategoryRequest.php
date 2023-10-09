<?php

namespace App\Http\Requests;

use App\Helpers\Constants\ErrorCode;
use Illuminate\Contracts\Validation\ValidationRule;

class SeoFilterCategoryRequest extends ApiRequest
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
                'query.categoryId' => 'required|numeric|exists:categories_categories,id',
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
                'query.categoryId.numeric' => ['code' => ErrorCode::Type, 'message' => 'categoryId field must be a numeric type'],
            ]
        );
    }
}
