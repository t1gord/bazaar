<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;

class SeoFilterCategoryMenuRequest extends ApiRequest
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
                'query.filterType' => 'required',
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
                'query.seoFilter.required' => 'filterType field is required',
            ]
        );
    }
}
