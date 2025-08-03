<?php
declare(strict_types=1);

namespace App\Services\UserDetail;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Http\Requests\UserDetail\FindRequest;
use App\Models\UserDetail;
use App\Repositories\UserDetailRepository;
use App\Services\BaseService;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class FindService extends BaseService implements ResponseInterface
{
    use ResponsableManager;
    private UserDetailRepository $userDetailRepository;
    private UserDetail $userDetail;
    private FindRequest $request;
    public function __construct(FindRequest $request)
    {
        $this->userDetailRepository = new UserDetailRepository();
        $this->request = $request;
    }

    public function validate(): void
    {
        $this->userDetail =  $this->userDetailRepository->get(with: ['user'], id: $this->request['id']);
    }

    public function response(): \Illuminate\Http\JsonResponse
    {
        try {
            $this->validate();
            $this->setTransaccionStatus(true);
            $this->setFullResponse($this->userDetail);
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
