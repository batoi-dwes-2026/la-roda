<?php

namespace App\Policies;

use App\Models\Intercanvi;
use App\Models\User;

/**
 * Regla d’autorització que Gate consulta abans de completar un intercanvi.
 */
class IntercanviPolicy
{
    /**
     * Només la persona que oferix el servici pot confirmar que s'ha completat.
     */
    public function complete(User $user, Intercanvi $intercanvi): bool
    {
        return $user->id === $intercanvi->servei->user_id;
    }
}
