<?php

namespace App\Actions;

use App\Enums\OrderStatus;
use App\Helpers\Constants\MoyskladOrderStatus;
use App\Models\Order;

class UpdateOrderStatus
{
    public function handle(\stdClass $customerOrder)
    {
        try {
            if (isset($customerOrder->state->name)) {
                $status = match ($customerOrder->state->name) {
                    MoyskladOrderStatus::CONFIRMED => OrderStatus::CONFIRMED->id(),
                    MoyskladOrderStatus::PICKED => OrderStatus::PICKED->id(),
                    MoyskladOrderStatus::SHIPPED => OrderStatus::SHIPPED->id(),
                    MoyskladOrderStatus::DELIVERED => OrderStatus::DELIVERED->id(),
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
