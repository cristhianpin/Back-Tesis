<?php

declare(strict_types=1);

namespace App\Core\Traits;

use Illuminate\Support\Arr;
use Illuminate\Http\JsonResponse;

/**
 * Trait ResponsableManager
 * Proporciona métodos para gestionar respuestas en un formato estandarizado.
 */
trait ResponsableManager
{
    /** @var array */
    private array $response = [
        'transaccion' => false
    ];

    /** @var int */
    private int $httpStatusCode = 200;

    /**
     * Establece el estado de la transacción.
     *
     * @param bool $estado
     */
    public function setTransaccionStatus(bool $estado): void
    {
        $this->response['transaccion'] = $estado;
    }

    /**
     * Establece un valor específico en la respuesta.
     *
     * @param string $key
     * @param mixed $value
     */
    public function setValueInResponse(string $key, $value): void
    {
        Arr::set($this->response, "data.$key", $value);
    }

    /**
     * Establece la respuesta completa.
     *
     * @param mixed $value
     */
    public function setFullResponse($value): void
    {
        Arr::set($this->response, "data", $value);
    }

    /**
     * Obtiene un valor específico de la respuesta.
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public function getValueFromResponse(string $key, $default = null): mixed
    {
        return Arr::get($this->response, $key, $default);
    }

    /**
     * Establece el código de estado HTTP.
     *
     * @param int $code
     */
    public function setHttpStatusCode(int $code): void
    {
        $this->httpStatusCode = $code;
    }

    /**
     * Devuelve la respuesta completa como JSON con el código de estado HTTP.
     *
     * @return JsonResponse
     */
    public function getResponse(): JsonResponse
    {
        return response()->json($this->response, $this->httpStatusCode);
    }

    /**
     * Establece un error completo en la respuesta.
     *
     * @param array $error
     * @param int $httpCode
     * @return void
     */
    public function setFullError(array $error, int $httpCode = 500): void
    {
        $this->response = array_merge($this->response, $error);
        $this->setTransaccionStatus(false);
        $this->setHttpStatusCode($httpCode);
    }

    /**
     * Establece un error en la respuesta.
     *
     * @param array|string $description
     * @param string $type
     * @param int $code
     * @return void
     */
    public function setError(array|string $description, string $type, int $code = 500): void
    {
        $this->response = [
            'transaccion' => false,
            'errorCode' => $code,
            'errorDescription' => $description,
            'errorType' => $type
        ];
        $this->setHttpStatusCode($code);
    }

    /**
     * Establece el tipo de error en la respuesta.
     *
     * @param string $type
     */
    public function setErrorType(string $type): void
    {
        Arr::set($this->response, 'errorType', $type);
        $this->setTransaccionStatus(false);
    }

    /**
     * Establece la descripción del error en la respuesta.
     *
     * @param string $description
     */
    public function setErrorDescription(string $description): void
    {
        Arr::set($this->response, 'errorDescription', $description);
        $this->setTransaccionStatus(false);
    }

    /**
     * Establece el código del error en la respuesta.
     *
     * @param int $code
     */
    public function setErrorCode(int $code): void
    {
        Arr::set($this->response, 'errorCode', $code);
        $this->setTransaccionStatus(false);
        $this->setHttpStatusCode($code);
    }
}
