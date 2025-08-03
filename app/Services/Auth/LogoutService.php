<?php
declare(strict_types=1);

namespace App\Services\Auth;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Services\BaseService;

class LogoutService extends BaseService implements ResponseInterface
{
    use ResponsableManager;
    public function __construct()
    {
    }

    public function response(): \Illuminate\Http\JsonResponse
    {
        auth()->logout(true);
        $this->setTransaccionStatus(true);
        $this->setValueInResponse('message', 'Se ha cerrado la sesión correctamente');
        return $this->getResponse();
    }
}
