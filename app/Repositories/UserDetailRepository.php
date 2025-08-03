<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Models\UserDetail;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class UserDetailRepository
{
    public function get(
        array $select = [],
        array $with = [],
        string $id = null,
        string $userId = null,
        bool $throwNotFound = false,
        string $throwMessageError = 'No se encontró el registro solicitado.'
    ): UserDetail|Model|null
    {
        $query = UserDetail::query();

        if (!empty($select)) {
            $query->select($select);
        }

        if (!empty($with)) {
            $query->with($with);
        }

        if (!empty($id)) {
            $query->where('id', $id);
        }

        if (!empty($userId)) {
            $query->where('user_id', $userId);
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
        $query = UserDetail::query();

        if (!empty($select)) {
            $query->select($select);
        }

        if (!empty($with)) {
            $query->with($with);
        }

        $query->whereHas('user', function ($query) {
            $query->whereNull('deleted_at');
        });

        $query->orderBy('created_at', 'DESC');

        $record = $query->get()->toArray();

        if ($throwNotFound && empty($record)) {
            throw new NotFoundHttpException($throwMessageError);
        }

        return $record;
    }

    public function getStudents(
        array $select = [],
        array $with = [],
        bool $throwNotFound = false,
        string $throwMessageError = 'No se encontraron estudiantes registrados.'
    ): array
    {
        $query = UserDetail::query();

        if (!empty($select)) {
            $query->select($select);
        }

        if (!empty($with)) {
            $query->with($with);
        }

        $query->whereHas('user.roles', function ($query) {
            $query->where('name', 'estudiante');
        });

        $query->whereHas('user', function ($query) {
            $query->whereNull('deleted_at');
        });

        $query->orderBy('created_at', 'DESC');

        $students = $query->get()->toArray();

        if ($throwNotFound && empty($students)) {
            throw new NotFoundHttpException($throwMessageError);
        }

        return $students;
    }


    public function save(array $data): UserDetail
    {
        $userDetail = UserDetail::where('id', $data['id'])->first();

        if (!$userDetail) {
            $userDetail = new UserDetail();
        }

        $userDetail->fill($data);
        $userDetail->save();

        return $userDetail;
    }
}
