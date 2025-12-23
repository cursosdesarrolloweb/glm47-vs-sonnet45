<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Mail\OrderStatusChanged;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    // LISTADO CON FILTROS
    public function index(Request $request)
    {
        $query = Order::query();

        // Filtro por estado
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filtro por fecha
        if ($request->filled('fecha_desde')) {
            $query->whereDate('created_at', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->whereDate('created_at', '<=', $request->fecha_hasta);
        }

        // Filtro por cliente (nombre o email)
        if ($request->filled('cliente')) {
            $cliente = $request->cliente;
            $query->where(function ($q) use ($cliente) {
                $q->where('customer_name', 'LIKE', "%{$cliente}%")
                  ->orWhere('customer_email', 'LIKE', "%{$cliente}%");
            });
        }

        // Ordenamiento
        $orders = $query->orderBy('created_at', 'desc')
                        ->with('items')
                        ->paginate(15);

        return view('orders.index', compact('orders'));
    }

    // MOSTRAR FORM CREAR PEDIDO
    public function create()
    {
        $products = Product::where('active', true)->get();
        return view('orders.create', compact('products'));
    }

    // GUARDAR PEDIDO NUEVO
    public function store(Request $request)
    {
        // Validación básica
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string|max:500',
            'notes' => 'nullable|string',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1|max:100',
        ]);

        try {
            // Generar número de pedido único
            $orderNumber = 'ORD-' . date('Ymd') . '-' . Str::random(6);

            // Calcular total
            $total = 0;
            $items = [];

            foreach ($validated['products'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                $subtotal = $product->price * $item['quantity'];
                $total += $subtotal;

                $items[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                ];
            }

            // Crear pedido
            $order = Order::create([
                'user_id' => 1,
                'order_number' => $orderNumber,
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'],
                'customer_address' => $validated['customer_address'],
                'notes' => $validated['notes'],
                'total' => $total,
                'status' => 'pendiente',
            ]);

            // Crear items del pedido
            foreach ($items as $item) {
                $order->items()->create($item);
            }

            return redirect()->route('orders.show', $order)
                           ->with('success', 'Pedido creado correctamente: ' . $orderNumber);

        } catch (\Exception $e) {
            return back()->with('error', 'Error al crear el pedido: ' . $e->getMessage())
                        ->withInput();
        }
    }

    // VER DETALLE DEL PEDIDO
    public function show(Order $order)
    {
        $order->load('items.product');
        return view('orders.show', compact('order'));
    }

    // CAMBIAR ESTADO CON NOTIFICACIÓN
    public function updateStatus(Request $request, Order $order)
    {
        // Validar que el nuevo estado sea válido
        $validated = $request->validate([
            'status' => 'required|in:pendiente,confirmado,enviado,entregado,cancelado',
        ]);

        $oldStatus = $order->status;
        $newStatus = $validated['status'];

        // Si es el mismo estado, no hacer nada
        if ($oldStatus === $newStatus) {
            return back()->with('info', 'El pedido ya tiene ese estado');
        }

        try {
            // Actualizar estado
            $order->update(['status' => $newStatus]);

            // Enviar email de notificación
            $this->sendStatusNotification($order, $oldStatus, $newStatus);

            return back()->with('success', "Estado actualizado a: {$newStatus}. Email enviado a {$order->customer_email}");

        } catch (\Exception $e) {
            return back()->with('error', 'Error al actualizar estado: ' . $e->getMessage());
        }
    }

    // Método privado para enviar notificación
    private function sendStatusNotification(Order $order, string $oldStatus, string $newStatus)
    {
        Mail::to($order->customer_email)
            ->send(new OrderStatusChanged($order, $oldStatus, $newStatus));
    }

    // EDITAR PEDIDO (mostrar form)
    public function edit(Order $order)
    {
        $products = Product::where('active', true)->get();
        return view('orders.edit', compact('order', 'products'));
    }

    // ACTUALIZAR PEDIDO
    public function update(Request $request, Order $order)
    {
        // No permitir editar si ya está enviado o entregado
        if (in_array($order->status, ['enviado', 'entregado', 'cancelado'])) {
            return back()->with('error', 'No se puede editar un pedido en estado ' . $order->status);
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string|max:500',
            'notes' => 'nullable|string',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1|max:100',
        ]);

        try {
            // Recalcular total
            $total = 0;
            $items = [];

            foreach ($validated['products'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                $subtotal = $product->price * $item['quantity'];
                $total += $subtotal;

                $items[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                ];
            }

            // Actualizar datos del pedido
            $order->update([
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'],
                'customer_address' => $validated['customer_address'],
                'notes' => $validated['notes'],
                'total' => $total,
            ]);

            // Eliminar items antiguos y crear nuevos
            $order->items()->delete();
            foreach ($items as $item) {
                $order->items()->create($item);
            }

            return redirect()->route('orders.show', $order)
                           ->with('success', 'Pedido actualizado correctamente');

        } catch (\Exception $e) {
            return back()->with('error', 'Error al actualizar: ' . $e->getMessage())
                        ->withInput();
        }
    }

    // ELIMINAR PEDIDO
    public function destroy(Order $order)
    {
        // Solo permitir eliminar pedidos pendientes
        if ($order->status !== 'pendiente') {
            return back()->with('error', 'Solo se pueden eliminar pedidos pendientes');
        }

        try {
            $orderNumber = $order->order_number;
            $order->delete();

            return redirect()->route('orders.index')
                           ->with('success', "Pedido {$orderNumber} eliminado correctamente");

        } catch (\Exception $e) {
            return back()->with('error', 'Error al eliminar: ' . $e->getMessage());
        }
    }
}
