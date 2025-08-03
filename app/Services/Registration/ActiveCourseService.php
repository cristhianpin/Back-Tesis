<?php

declare(strict_types=1);

namespace App\Services\Registration;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\UserDetail;
use App\Services\BaseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ActiveCourseService extends BaseService implements ResponseInterface
{
    use ResponsableManager;

    public function __construct()
    {
    }

    public function response(): JsonResponse
    {
        try {
            $today = Carbon::today();

            $userDetail = UserDetail::query()
                ->where('user_id', $this->getAuthUserId())
                ->firstOrFail();

            $enrolledCourseIds = Enrollment::query()
                ->where('user_detail_id', $userDetail->id)
                ->where('status', '!=', 'CANCELADA')
                ->whereHas('course', function ($query) use ($today) {
                    $query->whereDate('end_date', '>=', $today);
                })
                ->pluck('course_id')
                ->toArray();

            $recommendedCourses = Course::query()
                ->where('is_enabled', true)
                ->where('available_seats', '>', 0)
                ->whereDate('end_date', '>=', $today)
                ->whereNotIn('id', $enrolledCourseIds)
                ->orderBy('start_date', 'asc')
                ->get();

            $this->setFullResponse($recommendedCourses);
            $this->setTransaccionStatus(true);
        } catch (NotFoundHttpException $exception) {
            $this->setError(
                description: $exception->getMessage(),
                type: 'NOT_FOUND',
                code: 404
            );
        } catch (\Throwable $e) {
            $this->setError(
                description: 'Error interno en la recomendación: ' . $e->getMessage(),
                type: 'SERVER_ERROR',
                code: 500
            );
        }

        return $this->getResponse();
    }
}
