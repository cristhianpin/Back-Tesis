<?php
declare(strict_types=1);

namespace App\Services\Course;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Repositories\CourseRepository;
use App\Services\BaseService;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class IndexService extends BaseService implements ResponseInterface
{
    use ResponsableManager;
    private CourseRepository $courseRepository;
    private array $courses;
    public function __construct()
    {
        $this->courseRepository = new CourseRepository();
    }

    public function validate(): void
    {
        $this->courses =  $this->courseRepository->all();
    }

    public function response(): \Illuminate\Http\JsonResponse
    {
        try {
            $this->validate();
            $this->setTransaccionStatus(true);
            $this->setFullResponse($this->courses);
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
