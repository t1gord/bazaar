<?php

namespace App\Http\Requests;

use App\Helpers\Constants\ErrorCode;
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
                'query.id' => 'required_without:query.code|exclude_unless:query.code,null|numeric|exists:static_pages,id|bail',
                'query.code' => 'required_without:query.id|exclude_unless:query.id,null|string|exists:static_pages,code'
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
                'query.id.required_without' => [
                    'code' => ErrorCode::Required,
                    'message' => 'id or code is required'
                ],
                'query.id.exists' => 'Static Page with this id was not found',
                'query.id.numeric' => [
                    'code' => ErrorCode::Type,
                    'message' => 'id field must be a numeric type'
                ],
                'query.code.required_without' => [
                    'code' => ErrorCode::Required,
                    'message' => 'id or code is required'
                ],
                'query.code.exists' => 'Static Page with this code was not found',
                'query.code.string' => [
                    'code' => ErrorCode::Type,
                    'message' => 'code field must be a string type'
                ],
            ]
        );
    }
}
