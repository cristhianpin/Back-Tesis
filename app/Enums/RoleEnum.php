<?php

namespace App\Enums;

enum RoleEnum: string
{
    case ROOT = 'root';
    case ADMINISTRADOR = 'administrador';
    case ESTUDIANTE = 'estudiante';
    public static function getValues(): array
    {
        return [
            self::ROOT->value,
            self::ADMINISTRADOR->value,
            self::ESTUDIANTE->value,
        ];
    }

    public static function getLabel(string $value): string
    {
        return match ($value) {
            self::ROOT->value => 'Root',
            self::ADMINISTRADOR->value => 'Administrador',
            self::ESTUDIANTE->value => 'Estudiante',
            default => 'Desconocido',
        };
    }
}
