<?php
declare(strict_types=1);

namespace App\Services\UserDetail;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Http\Requests\UserDetail\FindRequest;
use App\Repositories\UserDetailRepository;
use App\Services\BaseService;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
class DeleteService extends BaseService implements ResponseInterface
{
    use ResponsableManager;
    private FindRequest $request;
    private UserDetailRepository $userDetailRepository;

    public function __construct(FindRequest $request)
    {
        $this->userDetailRepository = new UserDetailRepository();
        $this->request = $request;
    }

    public function delete(): bool
    {
        $userDetail = $this->userDetailRepository->get(
            with: ['user'],
            id: $this->request['id'],
        );
        $userDetail->user->is_enabled = false;
        $userDetail->user->save();
        return $userDetail->user->delete();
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
