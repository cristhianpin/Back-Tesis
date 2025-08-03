<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Enums\RoleEnum;
use App\Models\Role;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class RoleRepository
{
    public function all(
        array $select = [],
        array $with = [],
        bool $throwNotFound = false,
        string $throwMessageError = 'No se encontró el registro solicitado.'
    ): array
    {
        $query = Role::query();

        if (!empty($select)) {
            $query->select($select);
        }

        if (!empty($with)) {
            $query->with($with);
        }

        $query->whereIn('name', [RoleEnum::ADMINISTRADOR, RoleEnum::ESTUDIANTE]);

        $query->orderBy('created_at', 'DESC');

        $record = $query->get()->toArray();

        if ($throwNotFound && empty($record)) {
            throw new NotFoundHttpException($throwMessageError);
        }

        return $record;
    }
}
