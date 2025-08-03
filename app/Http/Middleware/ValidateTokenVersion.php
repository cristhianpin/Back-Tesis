<?php

namespace App\Http\Middleware;

use App\Core\Traits\ResponsableManager;
use Closure;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;

class ValidateTokenVersion
{
    use ResponsableManager;

    public function handle(Request $request, Closure $next)
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();
            $payload = JWTAuth::getPayload();

            if ($payload['token_version'] != $user->token_version) {
                $this->setErrorDescription('Token inválido. Debe iniciar sesión nuevamente.');
                $this->setErrorType('Authentication Error');
                $this->setErrorCode(401);
                return $this->getResponse();
            }

        } catch (JWTException $e) {
            $this->setErrorDescription('Token no válido o ausente.');
            $this->setErrorType('Authentication Error');
            $this->setErrorCode(401);
            return $this->getResponse();
        }

        return $next($request);
    }
}


