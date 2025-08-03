<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Models\TablePreference;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class TablePreferenceRepository
{
    /**
     * Obtiene un registro basado en los parámetros dados.
     *
     * @param array $select Columnas a seleccionar.
     * @param string|null $tableName Nombre de la tabla de preferencias.
     * @param string|null $userId ID del usuario propietario de la preferencia.
     * @param bool $throwNotFound Si `true`, lanza una excepción si el registro no existe.
     * @param string $throwMessageError Mensaje de error si no se encuentra el registro.
     * @return TablePreference|Model|null Retorna el modelo encontrado o `null`.
     */
    public function get(
        array $select = [],
        string $tableName = null,
        string $userId = null,
        bool $throwNotFound = false,
        string $throwMessageError = 'No se encontró la preferencia solicitada.'
    ): TablePreference|Model|null
    {
        $query = TablePreference::query();

        if (!empty($select)) {
            $query->select($select);
        }

        if (!empty($tableName)) {
            $query->where('table_name', $tableName);
        }

        if (!empty($userId)) {
            $query->where('user_id', $userId);
        }

        $record = $query->first();

        if ($throwNotFound && !$record) {
            throw new NotFoundHttpException($throwMessageError);
        }

        return $record;
    }

    /**
     * Guarda o actualiza una preferencia de tabla en la base de datos.
     *
     * @param array $data Datos a guardar o actualizar.
     * @return TablePreference Retorna el modelo guardado o actualizado.
     */
    public function save(array $data): TablePreference
    {
        $tablePreference = TablePreference::where('table_name', $data['table_name'])
            ->where('user_id', $data['user_id'])
            ->first();

        if (!$tablePreference) {
            $tablePreference = new TablePreference();
        }

        $tablePreference->fill($data);
        $tablePreference->save();

        return $tablePreference;
    }
}
