<?php
declare(strict_types=1);

namespace App\Services\Auth;

use App\Services\BaseService;
use Illuminate\Auth\Access\AuthorizationException;

class LoginBaseService extends BaseService
{
    /**
     * @var array
     */
    protected array $credentials;
    protected null|string|bool $token = null;

    public function __construct(array $credentials)
    {
        $request = array_intersect_key($credentials, array_flip(['email', 'password']));
        $this->credentials = $request;
    }

    /**
     * @throws AuthorizationException
     */
    public function credential(): void
    {
        if (!auth()->attempt($this->credentials)) {
            throw new AuthorizationException('Las credenciales no coinciden en nuestros registros.');
        }
        $this->token = auth()->attempt($this->credentials);
    }
}
