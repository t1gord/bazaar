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
            'query.review' => 'required_without:query.offer|nullable|string|max:10000',
            'query.offer' => 'required_without:query.review|nullable|string|max:10000',
            'query.userId' => 'sometimes|numeric|exists:users,id',
            'query.userName' => 'required_without:query.userId|string|max:255',
            'query.phone' => 'required_without:query.userId|numeric|digits:11',
            'query.email' => 'required_without:query.userId|email|string',
        ];
    }
}
