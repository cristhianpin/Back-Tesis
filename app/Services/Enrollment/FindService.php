<?php
declare(strict_types=1);

namespace App\Services\Enrollment;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Http\Requests\Enrollment\FindRequest;
use App\Models\Course;
use App\Models\Enrollment;
use App\Repositories\EnrollmentRepository;
use App\Services\BaseService;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class FindService extends BaseService implements ResponseInterface
{
    use ResponsableManager;
    private EnrollmentRepository $enrollmentRepository;
    private Enrollment $enrollment;
    private FindRequest $request;
    public function __construct(FindRequest $request)
    {
        $this->enrollmentRepository = new EnrollmentRepository();
        $this->request = $request;
    }

    public function validate(): void
    {
        $this->enrollment =  $this->enrollmentRepository->get(id: $this->request['id']);
    }

    public function response(): \Illuminate\Http\JsonResponse
    {
        try {
            $this->validate();
            $this->setTransaccionStatus(true);
            $this->setFullResponse($this->enrollment);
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
