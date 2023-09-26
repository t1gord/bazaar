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
                'query.id' => 'required_without:query.code|exists:static_blocks,id',
                'query.code' => 'required_without:query.id|string|exists:static_blocks,code'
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
                'query.id.exists' => 'StaticBlock this id was not found',
                'query.code.required' => 'code is required, must be a string',
                'query.code.exists' => 'StaticBlock with this code was not found'
            ]
        );
    }
}
