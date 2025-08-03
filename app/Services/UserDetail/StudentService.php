<?php
declare(strict_types=1);

namespace App\Services\UserDetail;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Repositories\UserDetailRepository;
use App\Services\BaseService;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class StudentService extends BaseService implements ResponseInterface
{
    use ResponsableManager;
    private UserDetailRepository $userDetailRepository;
    private array $userDetails;
    public function __construct()
    {
        $this->userDetailRepository = new UserDetailRepository();
    }

    public function validate(): void
    {
        $this->userDetails =  $this->userDetailRepository->getStudents();
    }

    public function response(): \Illuminate\Http\JsonResponse
    {
        try {
            $this->validate();
            $this->setTransaccionStatus(true);
            $this->setFullResponse($this->userDetails);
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
