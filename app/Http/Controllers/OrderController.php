<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Models\Product;
use App\OrderQuery;
use App\OrderStatus;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private OrderService $orderService,
        private OrderQuery $orderQuery
    ) {}

    public function index(): View
    {
        $filters = [
            'status' => request('status'),
            'fecha_desde' => request('fecha_desde'),
            'fecha_hasta' => request('fecha_hasta'),
            'cliente' => request('cliente'),
        ];

        $orders = $this->orderQuery
            ->applyFilters($filters)
            ->orderBy('created_at', 'desc')
            ->with('items')
            ->paginate(15);

        return view('orders.index', compact('orders'));
    }

    public function create(): View
    {
        $products = Product::where('active', true)->get();

        return view('orders.create', compact('products'));
    }

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        ['items' => $items, 'total' => $total] = $this->orderService->calculateOrderTotal($validated['products']);

        $orderData = [
            'user_id' => 1,
            'order_number' => $this->orderService->generateOrderNumber(),
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'customer_phone' => $validated['customer_phone'],
            'customer_address' => $validated['customer_address'],
            'notes' => $validated['notes'],
            'total' => $total,
            'status' => OrderStatus::Pendiente->value,
        ];

        $order = $this->orderService->createOrder($orderData, $items);

        return redirect()
            ->route('orders.show', $order)
            ->with('success', "Pedido creado correctamente: {$order->order_number}");
    }

    public function show(Order $order): View
    {
        $order->load('items.product');

        return view('orders.show', compact('order'));
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        $newStatus = OrderStatus::from($request->validated('status'));
        $oldStatus = OrderStatus::from($order->status);

        if ($oldStatus === $newStatus) {
            return back()->with('info', 'El pedido ya tiene ese estado');
        }

        $this->orderService->updateStatus($order, $newStatus);

        return back()
            ->with('success', "Estado actualizado a: {$newStatus->value}. Email enviado a {$order->customer_email}");
    }

    public function edit(Order $order): View
    {
        $products = Product::where('active', true)->get();

        return view('orders.edit', compact('order', 'products'));
    }

    public function update(UpdateOrderRequest $request, Order $order): RedirectResponse
    {
        if (! $this->orderService->canEditOrder($order)) {
            return back()->with('error', "No se puede editar un pedido en estado {$order->status}");
        }

        $validated = $request->validated();

        ['items' => $items, 'total' => $total] = $this->orderService->calculateOrderTotal($validated['products']);

        $orderData = [
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'customer_phone' => $validated['customer_phone'],
            'customer_address' => $validated['customer_address'],
            'notes' => $validated['notes'],
            'total' => $total,
        ];

        $this->orderService->updateOrder($order, $orderData, $items);

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Pedido actualizado correctamente');
    }

    public function destroy(Order $order): RedirectResponse
    {
        if (! $this->orderService->canDeleteOrder($order)) {
            return back()->with('error', 'Solo se pueden eliminar pedidos pendientes');
        }

        $orderNumber = $order->order_number;
        $order->delete();

        return redirect()
            ->route('orders.index')
            ->with('success', "Pedido {$orderNumber} eliminado correctamente");
    }
}
