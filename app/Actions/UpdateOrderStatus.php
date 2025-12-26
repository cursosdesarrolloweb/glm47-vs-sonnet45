<?php

namespace App\Actions;

use App\Enums\OrderStatus;
use App\Mail\OrderStatusChanged;
use App\Models\Order;
use Illuminate\Support\Facades\Mail;

class UpdateOrderStatus
{
    public function execute(Order $order, OrderStatus $newStatus): Order
    {
        $oldStatus = $order->status;

        if ($oldStatus === $newStatus) {
            return $order;
        }

        $order->update(['status' => $newStatus->value]);

        $this->sendNotification($order, $oldStatus, $newStatus);

        return $order->fresh();
    }

    private function sendNotification(Order $order, OrderStatus $oldStatus, OrderStatus $newStatus): void
    {
        Mail::to($order->customer_email)
            ->send(new OrderStatusChanged($order, $oldStatus->value, $newStatus->value));
    }
}
