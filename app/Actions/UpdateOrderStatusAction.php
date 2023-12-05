<?php

namespace App\Actions;

use App\Enums\OrderStatusEnum;
use App\Helpers\Constants\MoyskladOrderStatus;
use App\Models\Order;

class UpdateOrderStatusAction
{
    /**
     * @param \stdClass $customerOrder
     * @return void
     */
    public function handle(\stdClass $customerOrder): void
    {
        try {
            if (isset($customerOrder->state->name)) {
                $status = match ($customerOrder->state->name) {
                    MoyskladOrderStatus::CONFIRMED => OrderStatusEnum::CONFIRMED->id(),
                    MoyskladOrderStatus::PICKED => OrderStatusEnum::PICKED->id(),
                    MoyskladOrderStatus::SHIPPED => OrderStatusEnum::SHIPPED->id(),
                    MoyskladOrderStatus::DELIVERED => OrderStatusEnum::DELIVERED->id(),
                    MoyskladOrderStatus::RECEIVED => OrderStatusEnum::RECEIVED->id(),
                    default => false
                };

                $order = Order::where('uuid', $customerOrder->id)->first();

                if ($status !== false)
                    optional($order)->update(['status_id' => $status]);
            }
        } catch (\Exception $e) {
            \Log::error($e->getMessage());
        }
    }
}
