<?php
declare(strict_types=1);

namespace App\Services\Course;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Models\Course;
use App\Repositories\CourseRepository;
use App\Services\BaseService;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
class UpdateService extends BaseService implements ResponseInterface
{
    use ResponsableManager;
    private array $request;
    private CourseRepository $courseRepository;
    private Course $course;

    public function __construct(array $request)
    {
        $this->courseRepository = new CourseRepository();
        $this->request = $request;
    }

    public function update(): void
    {
        $course = $this->courseRepository->get(id: $this->request['id']);
        $this->course = $this->courseRepository->save([
            'id' => $this->request['id'],
            'name' => $this->request['name'],
            'start_date' => $this->request['start_date'],
            'end_date' => $this->request['end_date'],
            'description' => $this->request['description'],
            'period' => $this->request['period'] ?? $course->period,
            'tags' => $this->request['tags'] ?? $course->tags,
            'is_enabled' => $this->request['isEnabled'] ?? $course->is_enabled,
            'updated_by' => $this->getAuthUserId(),
        ]);
    }

    public function response(): \Illuminate\Http\JsonResponse
    {
        try {
            $this->update();
            $this->setTransaccionStatus(true);
            $this->setFullResponse($this->course);
        }catch (NotFoundHttpException $exception){
            $this->setError(
                description: $exception->getMessage(),
                type: 'NOT_FOUND',
                code: 404
            );
        }

        return $this->getResponse();
    }
}
