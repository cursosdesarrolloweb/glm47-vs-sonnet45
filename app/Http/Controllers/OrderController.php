<?php

namespace App\Http\Controllers;

use App\Actions\CreateOrder;
use App\Actions\UpdateOrder;
use App\Actions\UpdateOrderStatus;
use App\Enums\OrderStatus;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::query()
            ->applyFilters($request)
            ->latest()
            ->with('items')
            ->paginate(15);

        return view('orders.index', compact('orders'));
    }

    public function create(): View
    {
        $products = Product::query()
            ->where('active', true)
            ->get();

        return view('orders.create', compact('products'));
    }

    public function store(StoreOrderRequest $request, CreateOrder $createOrder): RedirectResponse
    {
        try {
            $order = $createOrder->execute($request->validated());

            return redirect()
                ->route('orders.show', $order)
                ->with('success', "Pedido creado correctamente: {$order->order_number}");
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Error al crear el pedido: '.$e->getMessage())
                ->withInput();
        }
    }

    public function show(Order $order): View
    {
        $order->load('items.product');

        return view('orders.show', compact('order'));
    }

    public function updateStatus(
        UpdateOrderStatusRequest $request,
        Order $order,
        UpdateOrderStatus $updateOrderStatus
    ): RedirectResponse {
        $newStatus = OrderStatus::from($request->validated('status'));

        if ($order->status === $newStatus) {
            return back()->with('info', 'El pedido ya tiene ese estado');
        }

        try {
            $updateOrderStatus->execute($order, $newStatus);

            return back()->with(
                'success',
                "Estado actualizado a: {$newStatus->label()}. Email enviado a {$order->customer_email}"
            );
        } catch (\Exception $e) {
            return back()->with('error', 'Error al actualizar estado: '.$e->getMessage());
        }
    }

    public function edit(Order $order): View
    {
        $products = Product::query()
            ->where('active', true)
            ->get();

        return view('orders.edit', compact('order', 'products'));
    }

    public function update(
        UpdateOrderRequest $request,
        Order $order,
        UpdateOrder $updateOrder
    ): RedirectResponse {
        try {
            $updateOrder->execute($order, $request->validated());

            return redirect()
                ->route('orders.show', $order)
                ->with('success', 'Pedido actualizado correctamente');
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Error al actualizar: '.$e->getMessage())
                ->withInput();
        }
    }

    public function destroy(Order $order): RedirectResponse
    {
        if (! $order->isDeletable()) {
            return back()->with('error', 'Solo se pueden eliminar pedidos pendientes');
        }

        try {
            $orderNumber = $order->order_number;
            $order->delete();

            return redirect()
                ->route('orders.index')
                ->with('success', "Pedido {$orderNumber} eliminado correctamente");
        } catch (\Exception $e) {
            return back()->with('error', 'Error al eliminar: '.$e->getMessage());
        }
    }
}
