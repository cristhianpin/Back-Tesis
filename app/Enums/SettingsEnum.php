<?php

namespace App\Enums;

enum SettingsEnum: string
{
    case IMAGE = 'image';
    case EMAIL = 'email';
    public static function getValues(): array
    {
        return [
            self::IMAGE->value,
            self::EMAIL->value
        ];
    }

    public static function getLabel(string $value): string
    {
        return match ($value) {
            self::IMAGE->value => 'Imagen',
            self::EMAIL->value => 'Email',
            default => 'Desconocido',
        };
    }
}
