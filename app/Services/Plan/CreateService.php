<?php
declare(strict_types=1);

namespace App\Services\Plan;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Models\CourseStudyPlan;
use App\Repositories\PlanRepository;
use App\Services\BaseService;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
class CreateService extends BaseService implements ResponseInterface
{
    use ResponsableManager;
    private array $request;
    private PlanRepository $planRepository;
    private CourseStudyPlan $courseStudyPlan;

    public function __construct(array $request)
    {
        $this->planRepository = new PlanRepository();
        $this->request = $request;
    }

    public function save(): void
    {
        $this->courseStudyPlan = $this->planRepository->save([
            'id' => null,
            'title' => $this->request['title'],
            'course_id' => $this->request['course_id'],
            'description' => $this->request['description'],
            'created_by' => $this->getAuthUserId(),
        ]);
    }

    public function response(): \Illuminate\Http\JsonResponse
    {
        try {
            $this->save();
            $this->setTransaccionStatus(true);
            $this->setFullResponse($this->courseStudyPlan);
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
