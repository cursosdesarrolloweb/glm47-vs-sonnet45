<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\OrderStatus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class OrderService
{
    /**
     * Estructura de un item de pedido.
     *
     * @return array<string, mixed>
     */
    public function buildOrderItem(Product $product, int $quantity): array
    {
        $subtotal = $product->price * $quantity;

        return [
            'product_id' => $product->id,
            'quantity' => $quantity,
            'price' => $product->price,
            'subtotal' => $subtotal,
        ];
    }

    /**
     * Calcular el total de una lista de productos con cantidades.
     *
     * @param  array<array{product_id: int, quantity: int}>  $productsData
     * @return array{items: array<array<string, mixed>>, total: float}
     */
    public function calculateOrderTotal(array $productsData): array
    {
        $items = [];
        $total = 0;

        foreach ($productsData as $itemData) {
            $product = Product::findOrFail($itemData['product_id']);
            $orderItem = $this->buildOrderItem($product, $itemData['quantity']);
            $items[] = $orderItem;
            $total += $orderItem['subtotal'];
        }

        return [
            'items' => $items,
            'total' => $total,
        ];
    }

    /**
     * Generar un número de pedido único.
     */
    public function generateOrderNumber(): string
    {
        return 'ORD-'.date('Ymd').'-'.Str::random(6);
    }

    /**
     * Crear un nuevo pedido con sus items.
     *
     * @param  array<string, mixed>  $orderData
     * @param  array<array<string, mixed>>  $items
     */
    public function createOrder(array $orderData, array $items): Order
    {
        return DB::transaction(function () use ($orderData, $items) {
            $order = Order::create($orderData);

            foreach ($items as $item) {
                $order->items()->create($item);
            }

            return $order;
        });
    }

    /**
     * Actualizar un pedido existente con nuevos items.
     *
     * @param  array<string, mixed>  $orderData
     * @param  array<array<string, mixed>>  $items
     */
    public function updateOrder(Order $order, array $orderData, array $items): Order
    {
        return DB::transaction(function () use ($order, $orderData, $items) {
            $order->update($orderData);

            $order->items()->delete();

            foreach ($items as $item) {
                $order->items()->create($item);
            }

            return $order->fresh();
        });
    }

    /**
     * Cambiar el estado de un pedido y enviar notificación.
     */
    public function updateStatus(Order $order, OrderStatus $newStatus): Order
    {
        $oldStatus = OrderStatus::from($order->status);

        if ($oldStatus === $newStatus) {
            return $order;
        }

        $order->update(['status' => $newStatus->value]);

        $this->sendStatusNotification($order, $oldStatus, $newStatus);

        return $order->fresh();
    }

    /**
     * Verificar si un pedido puede ser editado.
     */
    public function canEditOrder(Order $order): bool
    {
        return ! OrderStatus::from($order->status)->isNotEditable();
    }

    /**
     * Verificar si un pedido puede ser eliminado.
     */
    public function canDeleteOrder(Order $order): bool
    {
        return OrderStatus::from($order->status)->isDeletable();
    }

    /**
     * Enviar notificación de cambio de estado por email.
     */
    protected function sendStatusNotification(Order $order, OrderStatus $oldStatus, OrderStatus $newStatus): void
    {
        Mail::to($order->customer_email)
            ->send(new \App\Mail\OrderStatusChanged($order, $oldStatus->value, $newStatus->value));
    }
}
