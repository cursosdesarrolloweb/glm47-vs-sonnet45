<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pendiente = 'pendiente';
    case Confirmado = 'confirmado';
    case Enviado = 'enviado';
    case Entregado = 'entregado';
    case Cancelado = 'cancelado';

    public function label(): string
    {
        return match ($this) {
            self::Pendiente => 'Pendiente',
            self::Confirmado => 'Confirmado',
            self::Enviado => 'Enviado',
            self::Entregado => 'Entregado',
            self::Cancelado => 'Cancelado',
        };
    }

    public function isEditable(): bool
    {
        return match ($this) {
            self::Pendiente, self::Confirmado => true,
            default => false,
        };
    }

    public function isDeletable(): bool
    {
        return $this === self::Pendiente;
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
