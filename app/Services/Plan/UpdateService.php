<?php
declare(strict_types=1);

namespace App\Services\Plan;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Models\CourseStudyPlan;
use App\Repositories\PlanRepository;
use App\Services\BaseService;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
class UpdateService extends BaseService implements ResponseInterface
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

    public function update(): void
    {
        $course = $this->planRepository->get(id: $this->request['id']);
        $this->courseStudyPlan = $this->planRepository->save([
            'id' => $this->request['id'],
            'title' => $this->request['title'],
            'description' => $this->request['description'],
            'is_enabled' => $this->request['isEnabled'] ?? $course->is_enabled,
            'updated_by' => $this->getAuthUserId(),
        ]);
    }

    public function response(): \Illuminate\Http\JsonResponse
    {
        try {
            $this->update();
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
