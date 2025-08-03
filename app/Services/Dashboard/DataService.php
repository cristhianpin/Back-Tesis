<?php
declare(strict_types=1);

namespace App\Services\Dashboard;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use App\Services\BaseService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class DataService extends BaseService implements ResponseInterface
{
    use ResponsableManager;

    private array $request;

    public function __construct(array $request)
    {
        $this->request = $request;
    }

    public function response(): \Illuminate\Http\JsonResponse
    {
        try {

            $period = $this->request['period'] ?? null;

            // Cursos filtrados por periodo (si se especifica)
            $courseQuery = Course::query()->where('is_enabled', true);
            if ($period) {
                $courseQuery->where('period', $period);
            }
            $courseIds = $courseQuery->pluck('id');

            // Total de estudiantes
            $totalStudents = Enrollment::whereIn('course_id', $courseIds)->distinct('user_detail_id')->count('user_detail_id');

            $enrollmentsByCourse = Enrollment::select('courses.name', DB::raw('count(*) as total'))
                ->join('courses', 'courses.id', '=', 'enrollments.course_id')
                ->whereIn('course_id', $courseIds)
                ->groupBy('courses.name')
                ->orderBy('total', 'desc')
                ->get();
            // Métricas de matrículas por estado (filtradas por cursos del periodo)
            $pending = Enrollment::whereIn('course_id', $courseIds)->where('status', 'PENDIENTE')->count();
            $completed = Enrollment::whereIn('course_id', $courseIds)->where('status', 'COMPLETADA')->count();
            $cancelled = Enrollment::whereIn('course_id', $courseIds)->where('status', 'CANCELADA')->count();

            // Cursos activos
            $availableCourses = $courseIds->count();

            // Gráfico por estado
            $enrollmentsByStatus = Enrollment::select('status', DB::raw('count(*) as count'))
                ->whereIn('status', ['PENDIENTE', 'COMPLETADA', 'CANCELADA'])
                ->whereIn('course_id', $courseIds)
                ->groupBy('status')
                ->get();

            // Gráfico por mes
            $enrollmentsByMonth = Enrollment::select(
                DB::raw("TO_CHAR(enrolled_at, 'FMMonth') as month"),
                DB::raw('COUNT(*) as count'),
                DB::raw('MIN(enrolled_at) as date_order')
            )
                ->whereIn('course_id', $courseIds)
                ->whereYear('enrolled_at', Carbon::now()->year)
                ->groupBy(DB::raw("TO_CHAR(enrolled_at, 'FMMonth')"))
                ->orderBy('date_order')
                ->get();

            // Últimas 5 matrículas del periodo
            $latestEnrollments = Enrollment::with(['course', 'userDetail'])
                ->whereIn('course_id', $courseIds)
                ->latest('enrolled_at')
                ->take(5)
                ->get()
                ->map(function ($enrollment) {
                    return [
                        'student' => optional($enrollment->userDetail)->first_name . ' ' . optional($enrollment->userDetail)->last_name,
                        'course' => optional($enrollment->course)->name,
                        'status' => $enrollment->status,
                        'enrolled_at' => $enrollment->enrolled_at->toDateString(),
                    ];
                });

            // Cursos con pocos cupos en el periodo
            $coursesLowSeats = Course::select('name', 'available_seats', 'total_seats')
                ->where('available_seats', '<', 5)
                ->where('is_enabled', true)
                ->when($period, fn($q) => $q->where('period', $period))
                ->get();

            $this->setTransaccionStatus(true);
            $this->setFullResponse([
                'metrics' => [
                    'total_students' => $totalStudents,
                    'active_enrollments' => $pending,
                    'completed_enrollments' => $completed,
                    'available_courses' => $availableCourses,
                    'pending_validations' => $pending,
                    'canceled_enrollments' => $cancelled,
                ],
                'charts' => [
                    'enrollments_by_status' => $enrollmentsByStatus,
                    'enrollments_by_month' => $enrollmentsByMonth,
                    'enrollments_by_course' => $enrollmentsByCourse,
                ],
                'lists' => [
                    'latest_enrollments' => $latestEnrollments,
                    'courses_low_seats' => $coursesLowSeats,
                ],
            ]);
        } catch (NotFoundHttpException $exception) {
            $this->setError(
                description: $exception->getMessage(),
                type: 'NOT_FOUND',
                code: 404
            );
        }

        return $this->getResponse();
    }
}
