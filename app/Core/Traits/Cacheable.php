<?php

declare(strict_types=1);

namespace App\Core\Traits;

use Illuminate\Support\Facades\Cache;
use Closure;

trait Cacheable
{
    /**
     * Método reutilizable para manejar caché en modelos.
     *
     * @param string $key Clave única de caché.
     * @param int $minutes Duración en minutos.
     * @param Closure $callback Función a ejecutar si la caché no existe.
     * @return mixed
     */
    public function cacheRemember(string $key, int $minutes, Closure $callback): mixed
    {
        return Cache::remember($key, now()->addMinutes($minutes), $callback);
    }

    /**
     * Método para borrar la caché de una clave específica.
     *
     * @param string $key Clave de caché a borrar.
     */
    public function cacheForget(string $key): void
    {
        Cache::forget($key);
    }
}
