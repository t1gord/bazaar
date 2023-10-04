<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;

class StaticBlockShowRequest extends ApiRequest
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
                'query.id' => 'required_without:query.code|exclude_unless:query.code,null|numeric|exists:static_blocks,id',
                'query.code' => 'required_without:query.id|exclude_unless:query.id,null|string|exists:static_blocks,code'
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
                'query.id.required_without' => ['message' => 'id or code is required', 'code' => 'required'],
                'query.id.exists' => 'Static Block with this id was not found',
                'query.id.numeric' => ['message' => 'id must be a number', 'code' => 'type'],
                'query.code.required_without' => ['message' => 'id or code is required', 'code' => 'required'],
                'query.code.exists' => 'Static Block with this code was not found',
                'query.code.string' => ['message' => 'code must be a string', 'code' => 'type'],
            ]
        );
    }
}
