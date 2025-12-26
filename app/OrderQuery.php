<?php

namespace App;

use App\Models\Order;
use Illuminate\Database\Eloquent\Builder;

class OrderQuery
{
    /**
     * Aplicar filtros a la query de pedidos.
     *
     * @param  array{status?: string, fecha_desde?: string, fecha_hasta?: string, cliente?: string}  $filters
     */
    public function applyFilters(array $filters): Builder
    {
        $query = Order::query();

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['fecha_desde'])) {
            $query->whereDate('created_at', '>=', $filters['fecha_desde']);
        }

        if (! empty($filters['fecha_hasta'])) {
            $query->whereDate('created_at', '<=', $filters['fecha_hasta']);
        }

        if (! empty($filters['cliente'])) {
            $cliente = $filters['cliente'];
            $query->where(function (Builder $q) use ($cliente) {
                $q->where('customer_name', 'LIKE', "%{$cliente}%")
                    ->orWhere('customer_email', 'LIKE', "%{$cliente}%");
            });
        }

        return $query;
    }
}
