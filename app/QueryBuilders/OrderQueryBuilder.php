<?php

namespace App\QueryBuilders;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class OrderQueryBuilder extends Builder
{
    public function filterByStatus(?string $status): self
    {
        if (filled($status)) {
            $this->where('status', $status);
        }

        return $this;
    }

    public function filterByDateFrom(?string $dateFrom): self
    {
        if (filled($dateFrom)) {
            $this->whereDate('created_at', '>=', $dateFrom);
        }

        return $this;
    }

    public function filterByDateTo(?string $dateTo): self
    {
        if (filled($dateTo)) {
            $this->whereDate('created_at', '<=', $dateTo);
        }

        return $this;
    }

    public function filterByCustomer(?string $customer): self
    {
        if (filled($customer)) {
            $this->where(function ($query) use ($customer) {
                $query->where('customer_name', 'LIKE', "%{$customer}%")
                    ->orWhere('customer_email', 'LIKE', "%{$customer}%");
            });
        }

        return $this;
    }

    public function applyFilters(Request $request): self
    {
        return $this
            ->filterByStatus($request->input('status'))
            ->filterByDateFrom($request->input('fecha_desde'))
            ->filterByDateTo($request->input('fecha_hasta'))
            ->filterByCustomer($request->input('cliente'));
    }

    public function withRelations(): self
    {
        return $this->with('items.product');
    }

    public function latest($column = null): self
    {
        if (is_null($column)) {
            $column = 'created_at';
        }

        return $this->orderBy($column, 'desc');
    }
}
