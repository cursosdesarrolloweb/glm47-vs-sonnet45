@extends('layouts.app')

@section('title', 'Detalle de Pedido - ' . $order->order_number)

@section('content')
<!-- ENCABEZADO DEL PEDIDO -->
<div class="card">
    <div class="card-header">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h2>{{ $order->order_number }}</h2>
                <p style="color: #666; margin: 5px 0;">Creado: {{ $order->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <div style="text-align: right;">
                <span class="badge badge-{{ $order->status === 'entregado' ? 'success' : ($order->status === 'cancelado' ? 'danger' : ($order->status === 'enviado' ? 'info' : 'warning')) }}" style="font-size: 14px; padding: 10px 20px;">
                    {{ ucfirst($order->status) }}
                </span>
            </div>
        </div>
    </div>

    <!-- DATOS DEL CLIENTE -->
    <div class="section-title">Información del Cliente</div>
    <div class="form-row">
        <div>
            <p><strong>Nombre:</strong> {{ $order->customer_name }}</p>
            <p><strong>Email:</strong> <a href="mailto:{{ $order->customer_email }}">{{ $order->customer_email }}</a></p>
        </div>
        <div>
            <p><strong>Teléfono:</strong> {{ $order->customer_phone }}</p>
            <p><strong>Dirección:</strong> {{ $order->customer_address }}</p>
        </div>
    </div>

    @if($order->notes)
        <div style="margin-top: 20px; background-color: #f9f9f9; padding: 15px; border-radius: 4px; border-left: 4px solid #ffc107;">
            <strong>Notas:</strong>
            <p>{{ $order->notes }}</p>
        </div>
    @endif
</div>

<!-- PRODUCTOS DEL PEDIDO -->
<div class="card" style="margin-top: 30px;">
    <div class="card-header">
        <h3>Productos ({{ $order->items->count() }} artículos)</h3>
    </div>

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th style="text-align: right;">Precio Unitario</th>
                <th style="text-align: center;">Cantidad</th>
                <th style="text-align: right;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>
                        <strong>{{ $item->product->name ?? 'Producto (Eliminado)' }}</strong>
                        @if($item->product)
                            <br>
                            <span style="color: #999; font-size: 12px;">SKU: {{ $item->product->sku ?? 'N/A' }}</span>
                        @endif
                    </td>
                    <td style="text-align: right;">${{ number_format($item->price, 2) }}</td>
                    <td style="text-align: center;">{{ $item->quantity }}</td>
                    <td style="text-align: right;"><strong>${{ number_format($item->subtotal, 2) }}</strong></td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" style="text-align: right;">Total del Pedido:</th>
                <th style="text-align: right; font-size: 16px; color: #007bff;">
                    ${{ number_format($order->total, 2) }}
                </th>
            </tr>
        </tfoot>
    </table>
</div>

<!-- CAMBIAR ESTADO -->
@if(!in_array($order->status, ['entregado', 'cancelado']))
    <div class="card" style="margin-top: 30px; background-color: #f0f8ff;">
        <div class="card-header">
            <h3>Cambiar Estado</h3>
        </div>

        <form action="{{ route('orders.update-status', $order) }}" method="POST" style="display: flex; gap: 10px; align-items: flex-end;">
            @csrf
            @method('PATCH')

            <div style="flex: 1;">
                <label for="status">Nuevo Estado:</label>
                <select id="status" name="status" required>
                    <option value="">-- Selecciona un estado --</option>
                    <option value="pendiente" @selected($order->status === 'pendiente')>Pendiente</option>
                    <option value="confirmado" @selected($order->status === 'confirmado')>Confirmado</option>
                    <option value="enviado" @selected($order->status === 'enviado')>Enviado</option>
                    <option value="entregado">Entregado</option>
                    <option value="cancelado">Cancelado</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success">Actualizar Estado y Notificar</button>
        </form>

        <p style="color: #666; font-size: 12px; margin-top: 10px;">
            💌 Se enviará un email automático a {{ $order->customer_email }} informando el cambio de estado.
        </p>
    </div>
@endif

<!-- HISTORIAL DE CAMBIOS -->
<div class="card" style="margin-top: 30px;">
    <div class="card-header">
        <h3>Timeline</h3>
    </div>

    <div style="padding: 20px; border-left: 3px solid #007bff;">
        <div style="display: flex; gap: 15px;">
            <div style="width: 15px; height: 15px; background-color: #007bff; border-radius: 50%; margin-top: 3px; flex-shrink: 0;"></div>
            <div>
                <p><strong>Pedido Creado</strong></p>
                <p style="color: #666; font-size: 12px;">{{ $order->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        @if($order->updated_at->ne($order->created_at))
            <div style="display: flex; gap: 15px; margin-top: 20px;">
                <div style="width: 15px; height: 15px; background-color: #28a745; border-radius: 50%; margin-top: 3px; flex-shrink: 0;"></div>
                <div>
                    <p><strong>Última actualización</strong></p>
                    <p style="color: #666; font-size: 12px;">{{ $order->updated_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- ACCIONES -->
<div class="actions" style="margin-top: 30px; margin-bottom: 30px;">
    @if($order->status === 'pendiente' || $order->status === 'confirmado')
        <a href="{{ route('orders.edit', $order) }}" class="btn btn-secondary">Editar Pedido</a>
    @endif

    @if($order->status === 'pendiente')
        <form action="{{ route('orders.destroy', $order) }}" method="POST" style="display: inline;" onsubmit="return confirm('¿Eliminar este pedido? Esta acción no se puede deshacer.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Eliminar Pedido</button>
        </form>
    @endif

    <a href="{{ route('orders.index') }}" class="btn btn-secondary">Volver al Listado</a>
</div>
@endsection
