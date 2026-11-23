<?php

namespace App\Policies;

use App\Models\Servei;
use App\Models\User;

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
