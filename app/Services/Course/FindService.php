<?php
declare(strict_types=1);

namespace App\Services\Course;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Http\Requests\Course\FindRequest;
use App\Models\Course;
use App\Repositories\CourseRepository;
use App\Services\BaseService;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class FindService extends BaseService implements ResponseInterface
{
    use ResponsableManager;
    private CourseRepository $courseRepository;
    private Course $course;
    private FindRequest $request;
    public function __construct(FindRequest $request)
    {
        $this->courseRepository = new CourseRepository();
        $this->request = $request;
    }

    public function validate(): void
    {
        $this->course =  $this->courseRepository->get(id: $this->request['id']);
    }

    public function response(): \Illuminate\Http\JsonResponse
    {
        try {
            $this->validate();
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
