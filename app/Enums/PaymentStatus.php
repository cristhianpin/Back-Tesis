<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case PENDING = 'PENDIENTE';
    case APPROVAL = 'APROBADO';

    case REJECT = 'RECHAZADO';

    public static function getValues(): array
    {
        return [
            self::PENDING->value,
            self::APPROVAL->value,
            self::REJECT->value,
        ];
    }
}
