<?php
declare(strict_types=1);

namespace App\Services\Course;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Models\Course;
use App\Repositories\CourseRepository;
use App\Services\BaseService;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
class CreateService extends BaseService implements ResponseInterface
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

    public function save(): void
    {
        $this->course = $this->courseRepository->save([
            'id' => null,
            'name' => $this->request['name'],
            'modality' => $this->request['modality'],
            'total_seats' => $this->request['total_seats'],
            'available_seats' => $this->request['total_seats'],
            'start_date' => $this->request['start_date'],
            'end_date' => $this->request['end_date'],
            'period' => $this->request['period'],
            'tags' => $this->request['tags'],
            'description' => $this->request['description'],
            'created_by' => $this->getAuthUserId(),
        ]);
    }

    public function response(): \Illuminate\Http\JsonResponse
    {
        try {
            $this->save();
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
