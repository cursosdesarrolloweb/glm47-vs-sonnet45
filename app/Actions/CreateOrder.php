<?php

namespace App\Actions;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class CreateOrder
{
    public function execute(array $data, int $userId = 1): Order
    {
        $orderNumber = $this->generateOrderNumber();
        $items = $this->prepareOrderItems($data['products']);
        $total = $this->calculateTotal($items);

        $order = Order::create([
            'user_id' => $userId,
            'order_number' => $orderNumber,
            'customer_name' => $data['customer_name'],
            'customer_email' => $data['customer_email'],
            'customer_phone' => $data['customer_phone'],
            'customer_address' => $data['customer_address'],
            'notes' => $data['notes'] ?? null,
            'total' => $total,
            'status' => OrderStatus::Pendiente->value,
        ]);

        $this->createOrderItems($order, $items);

        return $order->fresh('items.product');
    }

    private function generateOrderNumber(): string
    {
        return 'ORD-'.date('Ymd').'-'.strtoupper(Str::random(6));
    }

    private function prepareOrderItems(array $products): Collection
    {
        return collect($products)->map(function ($item) {
            $product = Product::findOrFail($item['product_id']);

            return [
                'product_id' => $product->id,
                'quantity' => $item['quantity'],
                'price' => $product->price,
                'subtotal' => $product->price * $item['quantity'],
            ];
        });
    }

    private function calculateTotal(Collection $items): float
    {
        return $items->sum('subtotal');
    }

    private function createOrderItems(Order $order, Collection $items): void
    {
        $items->each(fn ($item) => $order->items()->create($item));
    }
}
