<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class CourseRepository
{
    public function get(
        array $select = [],
        array $with = [],
        string $id = null,
        bool $throwNotFound = false,
        string $throwMessageError = 'No se encontró el registro solicitado.'
    ): Course|Model|null
    {
        $query = Course::query();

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
        $query = Course::query();
        if (!empty($select)) {
            $query->select($select);
        }
        if (!empty($with)) {
            $query->with($with);
        }
        $query->whereNull('deleted_at');
        $query->orderBy('created_at', 'DESC');
        $record = $query->get()->toArray();
        if ($throwNotFound && empty($record)) {
            throw new NotFoundHttpException($throwMessageError);
        }
        return $record;
    }

    public function save(array $data): Course
    {
        $item = Course::where('id', $data['id'])->first();

        if (!$item) {
            $item = new Course();
        }

        $item->fill($data);
        $item->save();

        return $item;
    }
}
