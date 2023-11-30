<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class ApiRequest extends FormRequest
{

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'query' => 'required',
            'additional.limit' => 'sometimes|numeric',
            'additional.page' => 'sometimes|numeric',
            'additional.invertPick' => 'sometimes|boolean',
            'additional.userId' => 'sometimes|nullable|numeric',
            'additional.orderBy' => 'sometimes|string|in:cheap,expensive,new,popular',
            'additional.filter.year' => 'sometimes|string',
            'additional.filter.status' => 'sometimes|numeric',
        ];
    }


    /**
     * @return string[]
     */
    public function messages(): array
    {
        return [
            'query.required' => 'query is required',
        ];
    }


    /**
     * @throws HttpResponseException
     */
    public function failedValidation(Validator $validator)
    {
        $data = ['ok' => false, 'message' => $validator->errors()];

        foreach ($validator->errors()->all() as $message) {
            if (isset($message['code'])) {
                $data['code'] = $message['code'];
                break;
            }
        }

        if (!isset($data['code'])) {
            $data['code'] = strtolower((array_keys(\Arr::first($validator->failed()))[0]) ?? 'unknown');
        }

        throw new HttpResponseException(response()->json($data, 422));
    }
}
