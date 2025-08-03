<?php
declare(strict_types=1);

namespace App\Services\User;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Http\Requests\User\FindRequest;
use App\Models\ClientDetail;
use App\Models\UserDetail;
use App\Repositories\ClientDetailRepository;
use App\Repositories\UserDetailRepository;
use App\Services\BaseService;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class FindService extends BaseService implements ResponseInterface
{
    use ResponsableManager;
    private UserDetailRepository $userDetailRepository;
    private ?UserDetail $userDetail = null;
    private FindRequest $request;
    public function __construct(FindRequest $request)
    {
        $this->userDetailRepository = new UserDetailRepository();
        $this->request = $request;
    }

    public function validate(): void
    {
        $this->userDetail =  $this->userDetailRepository->get(with: ['user'], userId: $this->request['id']);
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
