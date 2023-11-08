<?php

namespace App\Actions;

use App\Enums\OrderStatus;
use App\Helpers\Constants\MoyskladOrderStatus;
use App\Models\Order;

class UpdateOrderStatus
{
    public function handle(\stdClass $customerOrder)
    {
        if (isset($customerOrder->state->name)) {
            $status = match ($customerOrder->state->name) {
                MoyskladOrderStatus::NEW => OrderStatus::NEW->id(),
                MoyskladOrderStatus::CONFIRMED => OrderStatus::CONFIRMED->id(),
                MoyskladOrderStatus::PICKED => OrderStatus::PICKED->id(),
                MoyskladOrderStatus::SHIPPED => OrderStatus::SHIPPED->id(),
                MoyskladOrderStatus::DELIVERED => OrderStatus::DELIVERED->id(),
            };

            Order::where('uuid', $customerOrder->id)->update(['status_id' => $status]);
        }
    }
}
