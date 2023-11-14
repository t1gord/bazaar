<?php

namespace App\Http\Requests;

use App\Helpers\Constants\ErrorCode;
use App\Models\SeoFilterCategory;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

class SeoFilterCategoryShowRequest extends ApiRequest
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
                'query.categoryId' => 'numeric|exists:categories_categories,id',
                'query.seoFilter' => 'required_without:query.url|string|exists:seo_filter_categories,seo_url',
                'query.url' => [
                    'required_without:query.seoFilter',
                    'string',
                    Rule::exists('urls', 'url')->where(function ($query) {
                        return $query->where('urlable_type', SeoFilterCategory::class);
                    }),
                ],
                'additional' => 'array',
                'additional.limit' => 'numeric',
                'additional.page' => 'numeric',
                'additional.orderBy' => 'string',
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
                'query.categoryId.exists' => 'Category with this categoryId was not found',
                'query.categoryId.numeric' => ['code' => ErrorCode::Type, 'message' => 'categoryId field must be a numeric type'],
                'query.seoFilter.required' => 'seoFilter is required',
                'query.seoFilter.exists' => 'SeoFilter with this seoFilter was not found',
                'query.seoFilter.string' => ['code' => ErrorCode::Type, 'message' => 'seoFilter field must be a string type'],
                'query.url.required' => 'url is required',
                'query.url.exists' => 'SeoFilter with this url was not found',
                'query.url.string' => ['code' => ErrorCode::Type, 'message' => 'url field must be a string type'],
            ]
        );
    }
}
