<?php

namespace App\Enums;

enum EnrollmentStatus: string
{
    case CANCELLED = 'CANCELADA';
    case COMPLETED = 'COMPLETADA';
    case PENDING = 'PENDIENTE';

    public static function getValues(): array
    {
        return [
            self::CANCELLED->value,
            self::COMPLETED->value,
            self::PENDING->value
        ];
    }

    public static function getLabel(string $value): string
    {
        return match ($value) {
            self::CANCELLED->value => 'CANCELADA',
            self::COMPLETED->value => 'COMPLETADA',
            self::PENDING->value => 'PENDIENTE',
            default => 'DESCONOCIDO',
        };
    }
}
