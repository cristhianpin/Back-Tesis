<?php
declare(strict_types=1);

namespace App\Services\Plan;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Repositories\PlanRepository;
use App\Services\BaseService;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
class DeleteService extends BaseService implements ResponseInterface
{
    use ResponsableManager;
    private PlanRepository $courseRepository;
    private string $planId;
    public function __construct(string $planId)
    {
        $this->courseRepository = new PlanRepository();
        $this->planId = $planId;
    }

    public function delete(): bool
    {
        $item = $this->courseRepository->get(
            id: $this->planId,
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
