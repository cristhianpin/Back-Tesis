<?php

namespace App\Http\Middleware;

use App\Core\Traits\ResponsableManager;
use Closure;
use Illuminate\Http\JsonResponse;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenExpiredException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenInvalidException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class JWTMiddleware
{
    use ResponsableManager;

    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @return JsonResponse|\Symfony\Component\HttpFoundation\Response
     */
    public function handle(\Illuminate\Http\Request $request, Closure $next): JsonResponse|\Symfony\Component\HttpFoundation\Response
    {
        try {
            JWTAuth::parseToken()->authenticate();
        } catch (TokenExpiredException|TokenInvalidException|JWTException $exception) {
            $this->setErrorDescription($exception->getMessage());
            $this->setErrorType('Authentication Error');
            $this->setErrorCode(401);

            return $this->getResponse();
        }

        return $next($request);
    }
}
