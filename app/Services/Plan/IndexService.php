<?php
declare(strict_types=1);

namespace App\Services\Plan;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Repositories\PlanRepository;
use App\Services\BaseService;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class IndexService extends BaseService implements ResponseInterface
{
    use ResponsableManager;
    private PlanRepository $planRepository;
    private array $plans;
    private string $courseId;
    public function __construct(string $courseId)
    {
        $this->courseId = $courseId;
        $this->planRepository = new PlanRepository();
    }

    public function validate(): void
    {
        $this->plans  =  $this->planRepository->all(courseId: $this->courseId);
    }

    public function response(): \Illuminate\Http\JsonResponse
    {
        try {
            $this->validate();
            $this->setTransaccionStatus(true);
            $this->setFullResponse($this->plans);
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
