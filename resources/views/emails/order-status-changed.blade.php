<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualización de Pedido</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .header {
            background-color: #2c3e50;
            color: white;
            padding: 20px;
            border-radius: 8px 8px 0 0;
            margin: -20px -20px 20px -20px;
        }
        h1 {
            margin: 0;
            font-size: 24px;
        }
        .status-box {
            background-color: #f0f0f0;
            padding: 15px;
            border-radius: 4px;
            margin: 20px 0;
            border-left: 4px solid #007bff;
        }
        .status-box p {
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table th {
            background-color: #f8f9fa;
            padding: 10px;
            text-align: left;
            border-bottom: 2px solid #dee2e6;
            font-weight: bold;
        }
        table td {
            padding: 10px;
            border-bottom: 1px solid #dee2e6;
        }
        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .total {
            text-align: right;
            font-size: 18px;
            font-weight: bold;
            padding: 15px;
            background-color: #e7f3ff;
            border-radius: 4px;
            margin: 20px 0;
        }
        .button {
            display: inline-block;
            padding: 12px 30px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin: 20px 0;
            text-align: center;
        }
        .button:hover {
            background-color: #0056b3;
        }
        .footer {
            text-align: center;
            color: #999;
            font-size: 12px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✓ Actualización de tu Pedido</h1>
        </div>

        <p>Hola <strong>{{ $order->customer_name }}</strong>,</p>

        <p>Tu pedido <strong>{{ $order->order_number }}</strong> ha cambiado de estado.</p>

        <div class="status-box">
            <p><strong>Estado anterior:</strong> {{ ucfirst($oldStatus) }}</p>
            <p><strong>Nuevo estado:</strong> <span style="color: #007bff; font-weight: bold;">{{ ucfirst($newStatus) }}</span></p>
        </div>

        <h3>Detalles del pedido:</h3>

        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th style="text-align: right;">Precio</th>
                    <th style="text-align: center;">Cantidad</th>
                    <th style="text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product->name ?? 'Producto (Eliminado)' }}</td>
                        <td style="text-align: right;">${{ number_format($item->price, 2) }}</td>
                        <td style="text-align: center;">{{ $item->quantity }}</td>
                        <td style="text-align: right;">${{ number_format($item->subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total">
            Total: ${{ number_format($order->total, 2) }}
        </div>

        <p style="text-align: center;">
            <a href="{{ route('orders.show', $order) }}" class="button">Ver Pedido en la Plataforma</a>
        </p>

        <p>Gracias por tu compra. Si tienes alguna pregunta, no dudes en contactarnos.</p>

        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ config('app.name', 'Gestión de Pedidos') }}. Todos los derechos reservados.</p>
        </div>
    </div>
</body>
</html>
