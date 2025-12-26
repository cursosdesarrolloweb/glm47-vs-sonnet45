<?php

namespace App\Actions;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Collection;

class UpdateOrder
{
    public function execute(Order $order, array $data): Order
    {
        $items = $this->prepareOrderItems($data['products']);
        $total = $this->calculateTotal($items);

        $order->update([
            'customer_name' => $data['customer_name'],
            'customer_email' => $data['customer_email'],
            'customer_phone' => $data['customer_phone'],
            'customer_address' => $data['customer_address'],
            'notes' => $data['notes'] ?? null,
            'total' => $total,
        ]);

        $this->syncOrderItems($order, $items);

        return $order->fresh('items.product');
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

    private function syncOrderItems(Order $order, Collection $items): void
    {
        $order->items()->delete();
        $items->each(fn ($item) => $order->items()->create($item));
    }
}
