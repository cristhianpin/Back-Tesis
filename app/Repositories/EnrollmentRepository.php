<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Models\Enrollment;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class EnrollmentRepository
{
    public function get(
        array $select = [],
        array $with = [],
        string $id = null,
        bool $throwNotFound = false,
        string $throwMessageError = 'No se encontró el registro solicitado.'
    ): Enrollment|Model|null
    {
        $query = Enrollment::query();

        if (!empty($select)) {
            $query->select($select);
        }

        if (!empty($with)) {
            $query->with($with);
        }

        if (!empty($id)) {
            $query->where('id', $id);
        }

        $record = $query->first();

        if ($throwNotFound && !$record) {
            throw new NotFoundHttpException($throwMessageError);
        }

        return $record;
    }

    public function all(
        array $select = [],
        array $with = [],
        bool $throwNotFound = false,
        string $throwMessageError = 'No se encontró el registro solicitado.'
    ): array
    {
        $query = Enrollment::query();
        if (!empty($select)) {
            $query->select($select);
        }
        if (!empty($with)) {
            $query->with($with);
        }
        $query->orderBy('created_at', 'DESC');
        $record = $query->get()->toArray();
        if ($throwNotFound && empty($record)) {
            throw new NotFoundHttpException($throwMessageError);
        }
        return $record;
    }


    public function allStatus(
        array $select = [],
        array $with = [],
        bool $throwNotFound = false,
        string $throwMessageError = 'No se encontró el registro solicitado.'
    ): array
    {
        $query = Enrollment::query();
        if (!empty($select)) {
            $query->select($select);
        }
        if (!empty($with)) {
            $query->with($with);
        }
        $query->whereIn('status', ['COMPLETADA', 'CANCELADA']);
        $query->orderBy('created_at', 'DESC');
        $record = $query->get()->toArray();
        if ($throwNotFound && empty($record)) {
            throw new NotFoundHttpException($throwMessageError);
        }
        return $record;
    }

    public function allPending(
        array $select = [],
        array $with = [],
        bool $throwNotFound = false,
        string $throwMessageError = 'No se encontró el registro solicitado.'
    ): array
    {
        $query = Enrollment::query();
        if (!empty($select)) {
            $query->select($select);
        }
        if (!empty($with)) {
            $query->with($with);
        }
        $query->whereIn('status', ['PENDIENTE']);
        $query->orderBy('created_at', 'DESC');
        $record = $query->get()->toArray();
        if ($throwNotFound && empty($record)) {
            throw new NotFoundHttpException($throwMessageError);
        }
        return $record;
    }
    public function getCourse(string $courseId): Model|\Illuminate\Database\Eloquent\Collection|\Illuminate\Database\Eloquent\Builder|array|null
    {
        return \App\Models\Course::query()->find($courseId);
    }

    public function save(array $data): Enrollment
    {
        $item = Enrollment::where('id', $data['id'])->first();

        if (!$item) {
            $item = new Enrollment();
        }

        $item->fill($data);
        $item->save();

        return $item;
    }
}
