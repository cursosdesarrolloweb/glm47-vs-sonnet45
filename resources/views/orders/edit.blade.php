@extends('layouts.app')

@section('title', 'Editar Pedido - ' . $order->order_number)

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Editar Pedido: {{ $order->order_number }}</h2>
        <p style="color: #666; margin: 5px 0; font-size: 14px;">Estado actual: <strong class="status-{{ $order->status->value }}">{{ $order->status->label() }}</strong></p>
    </div>

    <form action="{{ route('orders.update', $order) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- DATOS DEL CLIENTE -->
        <div class="section-title">Datos del Cliente</div>

        <div class="form-row">
            <div class="form-group">
                <label for="customer_name">Nombre Completo:</label>
                <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name', $order->customer_name) }}" required>
                @error('customer_name')
                    <div class="alert alert-error">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label for="customer_email">Email:</label>
                <input type="email" id="customer_email" name="customer_email" value="{{ old('customer_email', $order->customer_email) }}" required>
                @error('customer_email')
                    <div class="alert alert-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="customer_phone">Teléfono:</label>
                <input type="text" id="customer_phone" name="customer_phone" value="{{ old('customer_phone', $order->customer_phone) }}" required>
                @error('customer_phone')
                    <div class="alert alert-error">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label for="customer_address">Dirección:</label>
                <input type="text" id="customer_address" name="customer_address" value="{{ old('customer_address', $order->customer_address) }}" required>
                @error('customer_address')
                    <div class="alert alert-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-group form-row full">
            <label for="notes">Notas (opcional):</label>
            <textarea id="notes" name="notes">{{ old('notes', $order->notes) }}</textarea>
        </div>

        <!-- PRODUCTOS -->
        <div class="section-title">Productos del Pedido</div>

        <div id="products-container">
            @foreach($order->items as $index => $item)
                <div class="product-item">
                    <div class="product-item-row add">
                        <div class="form-group">
                            <label>Producto:</label>
                            <select name="products[{{ $index }}][product_id]" class="product-select" required>
                                <option value="">-- Selecciona un producto --</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}" data-price="{{ $product->price }}" @selected(old("products.$index.product_id", $item->product_id) == $product->id)>
                                        {{ $product->name }} - ${{ number_format($product->price, 2) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Cantidad:</label>
                            <input type="number" name="products[{{ $index }}][quantity]" value="{{ old("products.$index.quantity", $item->quantity) }}" min="1" max="100" class="quantity-input" required>
                        </div>
                        <button type="button" class="btn btn-danger btn-sm remove-product" style="margin-top: 22px;">Eliminar</button>
                    </div>
                </div>
            @endforeach
        </div>

        <button type="button" class="btn btn-secondary mb-3" id="add-product">+ Agregar Producto</button>

        <!-- RESUMEN -->
        <div class="card" style="margin-top: 30px; background-color: #f9f9f9;">
            <div class="card-header">
                <h3>Resumen</h3>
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
                <tbody id="summary-body">
                    <tr>
                        <td colspan="4" style="text-align: center; color: #999; padding: 20px;">
                            Agrega productos para ver el resumen
                        </td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" style="text-align: right;">Total:</th>
                        <th style="text-align: right; font-size: 18px;">
                            $<span id="total-amount">0.00</span>
                        </th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- BOTONES -->
        <div class="actions" style="margin-top: 30px;">
            <button type="submit" class="btn btn-success" id="submit-btn">Actualizar Pedido</button>
            <a href="{{ route('orders.show', $order) }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<script>
    let productCount = {{ $order->items->count() }};

    function updateSummary() {
        let products = [];
        let total = 0;

        document.querySelectorAll('#products-container .product-item').forEach((item, index) => {
            const select = item.querySelector('.product-select');
            const qtyInput = item.querySelector('.quantity-input');

            if (select.value && qtyInput.value) {
                const option = select.querySelector(`option[value="${select.value}"]`);
                const price = parseFloat(option.dataset.price);
                const qty = parseInt(qtyInput.value);
                const subtotal = price * qty;

                products.push({
                    index: index,
                    name: option.textContent.split(' - ')[0],
                    price: price,
                    qty: qty,
                    subtotal: subtotal
                });

                total += subtotal;
            }
        });

        // Actualizar tabla resumen
        const tbody = document.getElementById('summary-body');
        if (products.length === 0) {
            tbody.innerHTML = '<tr><td colspan="4" style="text-align: center; color: #999; padding: 20px;">Agrega productos para ver el resumen</td></tr>';
        } else {
            tbody.innerHTML = products.map(p => `
                <tr>
                    <td>${p.name}</td>
                    <td style="text-align: right;">$${p.price.toFixed(2)}</td>
                    <td style="text-align: center;">${p.qty}</td>
                    <td style="text-align: right;">$${p.subtotal.toFixed(2)}</td>
                </tr>
            `).join('');
        }

        document.getElementById('total-amount').textContent = total.toFixed(2);
        document.getElementById('submit-btn').disabled = products.length === 0;
    }

    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('product-select') || e.target.classList.contains('quantity-input')) {
            updateSummary();
        }
    });

    document.getElementById('add-product').addEventListener('click', function() {
        const container = document.getElementById('products-container');
        const html = `
            <div class="product-item">
                <div class="product-item-row add">
                    <div class="form-group">
                        <label>Producto:</label>
                        <select name="products[${productCount}][product_id]" class="product-select" required>
                            <option value="">-- Selecciona un producto --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                                    {{ $product->name }} - ${{ number_format($product->price, 2) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Cantidad:</label>
                        <input type="number" name="products[${productCount}][quantity]" value="1" min="1" max="100" class="quantity-input" required>
                    </div>
                    <button type="button" class="btn btn-danger btn-sm remove-product" style="margin-top: 22px;">Eliminar</button>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        productCount++;
        updateSummary();
    });

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-product')) {
            e.preventDefault();
            e.target.closest('.product-item').remove();
            updateSummary();
        }
    });

    // Inicializar
    updateSummary();
</script>
@endsection
