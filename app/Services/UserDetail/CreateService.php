<?php
declare(strict_types=1);

namespace App\Services\UserDetail;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Models\UserDetail;
use App\Notifications\TemporaryPasswordNotification;
use App\Repositories\UserDetailRepository;
use App\Repositories\UserRepository;
use App\Services\BaseService;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Illuminate\Support\Str;

class CreateService extends BaseService implements ResponseInterface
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

    public function save(): void
    {
        $temporaryPassword = Str::random(12);

        $user = $this->userRepository->save([
            'email' => $this->request['email'],
            'password' => $temporaryPassword,
            'is_enabled' => 1
        ]);

        $user->assignRole($this->request['roleName']);

        $this->userDetail = $this->userDetailRepository->save([
            'id' => $this->request['id'],
            'user_id' => $user->id,
            'first_name' => $this->request['firstName'],
            'last_name' => $this->request['lastName'],
            'phone' => $this->request['phone'] ?? null
        ]);

        $fullName = $this->request['firstName'] . ' ' . $this->request['lastName'];

        $user->notify(new TemporaryPasswordNotification(
            $fullName,
            $user->email,
            $temporaryPassword
        ));
    }

    public function response(): \Illuminate\Http\JsonResponse
    {
        try {
            $this->save();
            $this->setTransaccionStatus(true);
            $this->setFullResponse($this->userDetail);
        } catch (NotFoundHttpException $exception) {
            $this->setError(
                description: $exception->getMessage(),
                type: 'NOT_FOUND',
                code: 404
            );
        }

        return $this->getResponse();
    }
}
