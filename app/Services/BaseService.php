<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\Log;

abstract class BaseService
{
    /** @var string */
    protected string $modelLog = 'BaseService';


    public function getAuthUser(): ?\Illuminate\Contracts\Auth\Authenticatable
    {
        return auth()->user();
    }


    public function getAuthUserId(): int|string|null
    {
        return auth()->id();
    }

    /**
     * Save informational logs.
     *
     * @param string $codigo
     * @param mixed ...$logs
     * @return void
     */
    public function logInfo(string $codigo, ...$logs): void
    {
        Log::info("[{$this->modelLog}] {$codigo}", $logs);
    }

    /**
     * Save error logs.
     *
     * @param string $codigo
     * @param mixed ...$logs
     * @return void
     */
    public function logError(string $codigo, ...$logs): void
    {
        Log::error("[{$this->modelLog}] {$codigo}", $logs);
    }

    /**
     * Save warning logs.
     *
     * @param string $codigo
     * @param mixed ...$logs
     * @return void
     */
    public function logWarn(string $codigo, ...$logs): void
    {
        Log::warning("[{$this->modelLog}] {$codigo}", $logs);
    }

    /**
     * Save debug logs.
     *
     * @param string $codigo
     * @param mixed ...$logs
     * @return void
     */
    public function logDebug(string $codigo, ...$logs): void
    {
        Log::debug("[{$this->modelLog}] {$codigo}", $logs);
    }
}
