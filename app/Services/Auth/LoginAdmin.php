<?php
declare(strict_types=1);

namespace App\Services\Auth;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Illuminate\Support\Facades\Log;

class LoginAdmin extends LoginBaseService implements ResponseInterface
{
    use ResponsableManager;

    private User $user;
    public function __construct(array $credentials)
    {
        $this->user = new User();
        parent::__construct($credentials);
    }

    /**
     * Genera el payload para el token JWT.
     *
     * @return array
     * @throws AuthorizationException
     */
    public function payload(): array
    {
        $this->user = auth()->setToken($this->token)->user();
        $payload = [
            'id' => $this->user['id'],
            'sub' => $this->user['id'],
            'email' => $this->user['email'],
            'scopes' => [$this->user['role']],
        ];

        return $this->generateTokens($payload, $this->user['id']);
    }

    /**
     * @throws AuthorizationException
     */
    public function isEnabled(): void
    {
        $isEnabled = $this->user['is_enabled'] ?? false;
        if($isEnabled === false) {
            throw new AuthorizationException("Su cuenta ha sido desactivada por el administrador.");
        }
    }

    /**
     * Genera tokens de acceso y refresh con el payload proporcionado.
     *
     * @param array $payload
     * @param string $userId
     * @return array
     * @throws AuthorizationException
     */
    private function generateTokens(array $payload, string $userId): array
    {
        try {
            $accessToken = auth()->claims($payload)->tokenById($userId);
            $refreshToken = auth()->setTTL(config('jwt.refresh_ttl'))->claims($payload)->tokenById($userId);
        } catch (\Exception $e) {
            Log::error("Error al generar tokens JWT: " . $e->getMessage());
            throw new AuthorizationException("Error al generar el accessToken.");
        }
        return [
            'accessToken' => $accessToken,
            'refreshToken' => $refreshToken
        ];
    }

    public function inSession(): void
    {
        $this->user->session_status = true;
        $this->user->save();
    }

    /**
     * Genera la respuesta de autenticación en formato JSON.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function response(): \Illuminate\Http\JsonResponse
    {
        try {
            $this->credential();
            $tokens = $this->payload();
            $this->isEnabled();
            $this->inSession();
            $this->setTransaccionStatus(true);
            $this->setValueInResponse('token', $tokens['accessToken']);
            $this->setValueInResponse('refresh_token', $tokens['refreshToken']);
            $this->setValueInResponse('token_type', 'bearer');
            $this->setValueInResponse('expires_in', auth()->factory()->getTTL() * 60);
        } catch (AuthorizationException | NotFoundHttpException | \InvalidArgumentException $exception) {
            $this->setError(
                description : $exception->getMessage(),
                type: 'Authentication Error',
                code : 401
            );
        }
        return $this->getResponse();
    }
}
