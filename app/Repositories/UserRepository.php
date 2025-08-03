<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class UserRepository
{
    public function get(
        array $select = [],
        string $id = null,
        string $email = null,
        bool $throwNotFound = false,
        string $throwMessageError = 'No se encontró el registro solicitado.'
    ): User|Model|null
    {
        $query = User::query();

        if (!empty($select)) {
            $query->select($select);
        }

        if (!empty($email)) {
            $query->where('email', $email);
        }

        if (!empty($id)) {
            $query->where('id', $id);
        }

        $record = $query->first();

        if ($throwNotFound && !$record) {
            throw new NotFoundHttpException($throwMessageError);
        }

        return $record;
    }

    /**
     * Guarda o actualiza un usuario en la base de datos usando $this->save().
     *
     * @param array $data Datos del usuario a guardar o actualizar.
     * @return User Retorna el modelo del usuario guardado o actualizado.
     */
    public function save(array $data): User
    {
        $user = User::where('email', $data['email'])->first();

        if (!$user) {
            $user = new User();
        }

        $user->fill($data);
        $user->save();

        return $user;
    }
}
