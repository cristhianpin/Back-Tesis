<?php

declare(strict_types=1);

namespace App\Core\Traits;

trait JWTModelTrait
{
    /**
     * Obtener el identificador JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    /**
     * Obtener los claims personalizados para JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims(): array
    {
        return ['token_version' => $this->token_version];
    }
}
