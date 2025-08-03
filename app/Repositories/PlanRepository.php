<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Models\CourseStudyPlan;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class PlanRepository
{
    public function get(
        array $select = [],
        array $with = [],
        string $id = null,
        bool $throwNotFound = false,
        string $throwMessageError = 'No se encontró el registro solicitado.'
    ): CourseStudyPlan|Model|null
    {
        $query = CourseStudyPlan::query();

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
        string $courseId = null,
        bool $throwNotFound = false,
        string $throwMessageError = 'No se encontró el registro solicitado.'
    ): array
    {
        $query = CourseStudyPlan::query();
        if (!empty($select)) {
            $query->select($select);
        }
        if (!empty($with)) {
            $query->with($with);
        }
        if (!empty($courseId)) {
            $query->where('course_id', $courseId);
        }
        $query->whereNull('deleted_at');
        $query->orderBy('created_at', 'DESC');
        $record = $query->get()->toArray();
        if ($throwNotFound && empty($record)) {
            throw new NotFoundHttpException($throwMessageError);
        }
        return $record;
    }

    public function save(array $data): CourseStudyPlan
    {
        $item = CourseStudyPlan::where('id', $data['id'])->first();

        if (!$item) {
            $item = new CourseStudyPlan();
        }

        $item->fill($data);
        $item->save();

        return $item;
    }
}
