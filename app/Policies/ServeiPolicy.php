<?php

namespace App\Policies;

use App\Models\Servei;
use App\Models\User;

/**
 * Centralitza els permisos sobre un servici: només el seu oferent pot modificar-lo
 * o eliminar-lo. Ocultar un botó en HTML no substituïx esta comprovació.
 */
class ServeiPolicy
{
    public function update(User $user, Servei $servei): bool
    {
        return $user->id === $servei->user_id;
    }

    public function delete(User $user, Servei $servei): bool
    {
        return $this->update($user, $servei);
    }
}
