<?php

namespace App\Http\Requests;

use App\Helpers\Constants\ErrorCode;
use Illuminate\Contracts\Validation\ValidationRule;

class CityRequest extends ApiRequest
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
                'query.id' => 'required_without_all:query.code,query.all|numeric|exists:cities,id',
                'query.code' => 'required_without_all:query.id,query.all|string|exists:cities,slug',
                'query.all' => 'required_without_all:query.id,query.code|boolean',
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
                'query.id.exists' => 'City with this id was not found',
                'query.id.numeric' => [
                    'code' => ErrorCode::Type,
                    'message' => 'id field must be a numeric type'
                ],
                'query.id.required_without_all' => [
                    'code' => ErrorCode::Required,
                    'message' => 'id is required without code and all fields'
                ],
                'query.code.exists' => 'City with this code was not found',
                'query.code.string' => [
                    'code' => ErrorCode::Type,
                    'message' => 'code field must be a string type'
                ],
                'query.code.required_without_all' => [
                    'code' => ErrorCode::Required,
                    'message' => 'code is required without id and all fields'
                ],
                'query.all.required_without_all' => [
                    'code' => ErrorCode::Required,
                    'message' => 'all is required without id and code fields'
                ],
                'query.all.boolean' => [
                    'code' => ErrorCode::Type,
                    'message' => 'all field must be a boolean type'
                ],
            ]
        );
    }
}
