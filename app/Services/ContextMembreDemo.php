<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Request;

/**
 * Context docent temporal per provar papers diferents abans d'afegir auth.
 *
 * Esta classe només existix en R3M4 i serà retirada en R3M5. No és un sistema
 * d'autenticació ni atorga identitat de manera segura.
 */
class ContextMembreDemo
{
    public function actual(Request $request): User
    {
        $identificador = $request->session()->get('demo_user_id');

        if (is_int($identificador)) {
            $membre = User::query()->find($identificador);

            if ($membre !== null) {
                return $membre;
            }
        }

        return User::query()->where('email', 'aina@example.test')->firstOrFail();
    }

    public function canviar(Request $request, User $membre): void
    {
        $request->session()->put('demo_user_id', $membre->getKey());
    }
}
