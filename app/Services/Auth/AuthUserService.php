<?php
declare(strict_types=1);

namespace App\Services\Auth;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Services\BaseService;

class AuthUserService extends BaseService implements ResponseInterface
{
    use ResponsableManager;
    public function __construct()
    {
    }
    /**
     * Handles the Refresh process.
     *
     */
    public function response(): \Illuminate\Http\JsonResponse
    {
        $this->setTransaccionStatus(true);
        $this->setFullResponse(auth()->user());
        return $this->getResponse();
    }
}
