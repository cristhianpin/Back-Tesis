<?php
declare(strict_types=1);

namespace App\Services\UserDetail;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Models\UserDetail;
use App\Repositories\UserDetailRepository;
use App\Repositories\UserRepository;
use App\Services\BaseService;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
class UpdateService extends BaseService implements ResponseInterface
{
    use ResponsableManager;
    private array $request;
    private UserDetailRepository $userDetailRepository;
    private UserRepository $userRepository;
    private UserDetail $userDetail;

    public function __construct(array $request)
    {
        $this->userDetailRepository = new UserDetailRepository();
        $this->userRepository = new UserRepository();
        $this->request = $request;
    }

    public function update(): void
    {
        $user = $this->userRepository->get(email: $this->request['email']);
        $this->userRepository->save([
            'email' => $this->request['email'],
            'is_enabled' => $this->request['isEnabled'] ?? $user->is_enabled
        ]);
        $user->syncRoles([$this->request['roleName']]);
        $this->userDetail = $this->userDetailRepository->save([
            'first_name' => $this->request['firstName'],
            'last_name' => $this->request['lastName'],
            'address' => $this->request['address'],
            'idNumber' => $this->request['idNumber'],
            'phone' => $this->request['phone'],
            'birth_date' => $this->request['birthDate'],
            'id' => $this->request['id'],
        ]);
    }

    public function response(): \Illuminate\Http\JsonResponse
    {
        try {
            $this->update();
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
