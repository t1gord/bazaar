<?php

namespace App\Http\Requests;

use App\Helpers\Constants\ErrorCode;
use App\Enums\PromoBlockTypeEnum;
use Illuminate\Validation\Rules\Enum;

class MainPagePromoBlockRequest extends ApiRequest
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
                'query.type' => [
                    'required',
                    new Enum(PromoBlockTypeEnum::class)
                ],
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
                'query.type.required' => 'type is required',
                Enum::class => [
                    'query.type' => [
                        'code' => ErrorCode::Unexpected, 'message' => 'unexpected value of type'
                    ],
                ],
            ]
        );
    }
}
