<?php

namespace App\Http\Requests;

use App\Helpers\Constants\ErrorCode;

class ReviewStoreRequest extends ApiRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'query.review' => 'required|string|max:1000',
            'query.offer' => 'string|max:500',
            'query.userId' => 'sometimes|numeric|exists:users,id',
            'query.userName' => 'required|string|max:255',
            'query.phone' => 'required|numeric',
            'query.email' => 'required|email|string',
        ];
    }
}
