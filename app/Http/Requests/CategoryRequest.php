<?php

namespace App\Http\Requests;

use App\Helpers\Constants\ErrorCode;
use App\Models\Category;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

class CategoryRequest extends ApiRequest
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
                'query.id' => 'required_without:query.chainUrl|numeric|exists:categories_categories,id',
                'query.chainUrl' => [
                    'required_without:query.id',
                    'string',
                    Rule::exists('urls', 'url')->where(function ($query) {
                        return $query->where('urlable_type', Category::class);
                    })
                ],
                'additional.orderBy' => 'string',
                'additional.invertPick' => 'boolean',
                'query.productsFilter' => 'array:radio,checkbox,range,switch',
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
                'query.id.required_without' => ['code' => ErrorCode::Required, 'id is required without chainUrl'],
                'query.id.exists' => 'Category with this id was not found',
                'query.id.numeric' => ['code' => ErrorCode::Type, 'message' => 'userId field must be a numeric type'],
                'query.chainUrl.required_without' => ['code' => ErrorCode::Required, 'chainUrl is required without id'],
                'query.chainUrl.string' => ['code' => ErrorCode::Type, 'message' => 'chainUrl field must be a string type'],
            ]
        );
    }
}
