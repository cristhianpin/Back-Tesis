<?php
declare(strict_types=1);

namespace App\Services\User;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Http\Requests\User\ResetPasswordRequest;
use App\Models\User;
use App\Repositories\UserRepository;
use App\Services\BaseService;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

class ResetPasswordService extends BaseService implements ResponseInterface
{
    use ResponsableManager;

    private ResetPasswordRequest $request;
    private UserRepository $userRepository;
    private ?User $user = null;

    public function __construct(ResetPasswordRequest $request)
    {
        $this->userRepository = new UserRepository();
        $this->request = $request;
    }

    public function validateRequest(): void
    {
        $this->user = $this->userRepository->get(id: $this->request['id']);

        if (!Hash::check($this->request['currentPassword'], $this->user->getAuthPassword())) {
            throw new UnprocessableEntityHttpException("La contraseña actual no es correcta.");
        }

        if ($this->request['password1'] !== $this->request['password2']) {
            throw new UnprocessableEntityHttpException("Las contraseñas no coinciden.");
        }
    }

    public function update(): User
    {
        $this->userRepository->save([
            'email'       => $this->user['email'],
            'password' => Hash::make($this->request['password1'])
        ]);

        return $this->user;
    }

    public function response(): \Illuminate\Http\JsonResponse
    {
        try {
            $this->validateRequest();
            $this->setTransaccionStatus(true);
            $this->setFullResponse($this->update());
        } catch (NotFoundHttpException|UnprocessableEntityHttpException $exception) {
            $this->setError(
                description: $exception->getMessage(),
                type: 'VALIDATION_ERROR',
                code: 422
            );
        }

        return $this->getResponse();
    }
}

