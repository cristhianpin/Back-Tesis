<?php
declare(strict_types=1);

namespace App\Services\Course;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Http\Requests\Course\FindRequest;
use App\Repositories\CourseRepository;
use App\Services\BaseService;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
class DeleteService extends BaseService implements ResponseInterface
{
    use ResponsableManager;
    private FindRequest $request;
    private CourseRepository $courseRepository;

    public function __construct(FindRequest $request)
    {
        $this->courseRepository = new CourseRepository();
        $this->request = $request;
    }

    public function delete(): bool
    {
        $item = $this->courseRepository->get(
            id: $this->request['id'],
        );
        $item->is_enabled = false;
        $item->deleted_by = $this->getAuthUserId();
        $item->save();
        return $item->delete();
    }

    public function response(): \Illuminate\Http\JsonResponse
    {
        try {
            $this->setTransaccionStatus(true);
            $this->setFullResponse($this->delete());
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
