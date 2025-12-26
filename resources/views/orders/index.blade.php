@extends('layouts.app')

@section('title', 'Listado de Pedidos')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Filtros de Búsqueda</h2>
    </div>

    <div class="filters">
        <form method="GET" action="{{ route('orders.index') }}">
            <div class="form-row">
                <div class="form-group">
                    <label for="cliente">Cliente (nombre o email):</label>
                    <input type="text" id="cliente" name="cliente" value="{{ request('cliente') }}" placeholder="Buscar por nombre o email">
                </div>
                <div class="form-group">
                    <label for="status">Estado:</label>
                    <select id="status" name="status">
                        <option value="">-- Todos los estados --</option>
                        <option value="pendiente" @selected(request('status') === 'pendiente')>Pendiente</option>
                        <option value="confirmado" @selected(request('status') === 'confirmado')>Confirmado</option>
                        <option value="enviado" @selected(request('status') === 'enviado')>Enviado</option>
                        <option value="entregado" @selected(request('status') === 'entregado')>Entregado</option>
                        <option value="cancelado" @selected(request('status') === 'cancelado')>Cancelado</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="fecha_desde">Desde:</label>
                    <input type="date" id="fecha_desde" name="fecha_desde" value="{{ request('fecha_desde') }}">
                </div>
                <div class="form-group">
                    <label for="fecha_hasta">Hasta:</label>
                    <input type="date" id="fecha_hasta" name="fecha_hasta" value="{{ request('fecha_hasta') }}">
                </div>
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-primary">Buscar</button>
                <a href="{{ route('orders.index') }}" class="btn btn-secondary">Limpiar Filtros</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Listado de Pedidos ({{ $orders->total() }} pedidos)</h2>
    </div>

    @if($orders->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Número</th>
                    <th>Cliente</th>
                    <th>Email</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td><strong>{{ $order->order_number }}</strong></td>
                        <td>{{ $order->customer_name }}</td>
                        <td>{{ $order->customer_email }}</td>
                        <td class="text-right"><strong>${{ number_format($order->total, 2) }}</strong></td>
                        <td>
                            <span class="badge badge-{{ $order->status->value === 'entregado' ? 'success' : ($order->status->value === 'cancelado' ? 'danger' : ($order->status->value === 'enviado' ? 'info' : 'warning')) }}">
                                {{ $order->status->label() }}
                            </span>
                        </td>
                        <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-primary btn-sm">Ver</a>
                                <a href="{{ route('orders.edit', $order) }}" class="btn btn-secondary btn-sm">Editar</a>
                                @if($order->isDeletable())
                                    <form action="{{ route('orders.destroy', $order) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Eliminar este pedido?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination">
            {{ $orders->links() }}
        </div>
    @else
        <div style="padding: 40px; text-align: center; color: #999;">
            <p>No hay pedidos que coincidan con los filtros.</p>
        </div>
    @endif
</div>
@endsection
