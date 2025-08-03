<?php

declare(strict_types=1);

namespace App\Core\Interfaces;

interface ResponseInterface
{

    public function response(): \Illuminate\Http\JsonResponse;
}
