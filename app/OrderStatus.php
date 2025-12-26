<?php

namespace App;

enum OrderStatus: string
{
    case Pendiente = 'pendiente';
    case Confirmado = 'confirmado';
    case Enviado = 'enviado';
    case Entregado = 'entregado';
    case Cancelado = 'cancelado';

    /**
     * Estados desde los cuales no se puede editar un pedido.
     */
    public function isNotEditable(): bool
    {
        return in_array($this, [self::Enviado, self::Entregado, self::Cancelado]);
    }

    /**
     * Estados desde los cuales se puede eliminar un pedido.
     */
    public function isDeletable(): bool
    {
        return $this === self::Pendiente;
    }
}
