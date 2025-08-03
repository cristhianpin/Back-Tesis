<?php
declare(strict_types=1);

namespace App\Services\Role;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Repositories\RoleRepository;
use App\Repositories\UserDetailRepository;
use App\Services\BaseService;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class IndexService extends BaseService implements ResponseInterface
{
    use ResponsableManager;
    private RoleRepository $roleRepository;
    private array $roles;
    public function __construct()
    {
        $this->roleRepository = new RoleRepository();
    }

    public function validate(): void
    {
        $this->roles =  $this->roleRepository->all();
    }

    public function response(): \Illuminate\Http\JsonResponse
    {
        try {
            $this->validate();
            $this->setTransaccionStatus(true);
            $this->setFullResponse($this->roles);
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
