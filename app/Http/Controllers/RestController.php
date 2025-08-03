<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Interfaces\ResponseInterface;

class RestController extends Controller
{
    /**
     * Override callAction to process responses.
     *
     * @param string $method
     * @param array $parameters
     * @return mixed
     */
    public function callAction($method, $parameters): mixed
    {
        $response = parent::callAction($method, $parameters);

        if ($response instanceof ResponseInterface) {
            $response = $response->response();
        }

        return $response;
    }
}

