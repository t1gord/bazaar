<?php

namespace App\Http\Requests;

use App\Helpers\Constants\ErrorCode;
use Illuminate\Contracts\Validation\ValidationRule;

class DeliveryMethodUpdateRequest extends ApiRequest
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
                'query.deliveryId' => 'required|numeric|exists:delivery_methods,id',
                'query.userId' => 'required|numeric|exists:users,id',
                'query.deliveryData' => 'required',
                'query.deliveryData.deliveryId' => 'numeric|exists:deliveries,id',
                'query.deliveryData.userName' => 'string|filled',
                'query.deliveryData.userPhone' => 'string|filled',
                'query.deliveryData.userEmail' => 'string|filled',
                'query.deliveryData.city' => 'string|filled',
                'query.deliveryData.street' => 'string|filled',
                'query.deliveryData.house' => 'string',
                'query.deliveryData.flat' => 'string',
                'query.deliveryData.type' => 'string|filled',
                'query.deliveryData.pickupPointId' => 'required_if:query.deliveryData.deliveryId,2|string|filled',
                'query.deliveryData.postalCode' => 'required_if:query.deliveryData.deliveryId,1|string|filled',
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
                'query.deliveryId.required' => 'deliveryId is required',
                'query.deliveryData.required' => 'deliveryData is required',
                'query.deliveryId.exists' => 'Delivery Method with this deliveryId was not found',
                'query.deliveryId.numeric' => [
                    'code' => ErrorCode::Type,
                    'message' => 'deliveryId field must be a numeric type'
                ],
                'query.userId.required' => 'userId is required',
                'query.userId.exists' => 'User with this userId was not found',
                'query.userId.numeric' => [
                    'code' => ErrorCode::Type,
                    'message' => 'userId field must be a numeric type'
                ],
            ]
        );
    }
}
