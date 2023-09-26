<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;

class StaticPageShowRequest extends ApiRequest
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
                'query.id' => 'required_without:query.code|exists:static_pages,id',
                'query.code' => 'required_without:query.id|string|exists:static_pages,code'
            ]
        );
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string,
     */
    public function messages(): array
    {
        return array_merge(
            parent::messages(),
            [
                'query.id.required' => 'id is required',
                'query.id.exists' => 'StaticPage this id was not found',
                'query.code.required' => 'code is required, must be a string',
                'query.code.exists' => 'StaticPage with this code was not found'
            ]
        );
    }
}
