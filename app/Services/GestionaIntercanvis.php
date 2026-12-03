<?php

namespace App\Services;

use App\Events\IntercanviCompletat;
use App\Models\Intercanvi;
use App\Models\Servei;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;

/**
 * Gestiona el cicle de l’intercanvi. Sol·licitar no reserva tokens: el saldo es
 * comprova de nou en completar. La transacció desfà tots els canvis si hi ha error.
 */
class GestionaIntercanvis
{
    /**
     * Crea una sol·licitud pendent sense moure encara cap token.
     */
    public function sollicitar(Servei $servei, User $sollicitant): Intercanvi
    {
        if (! $servei->actiu) {
            throw new DomainException(__('El servici no està disponible.'));
        }

        if ($servei->user_id === $sollicitant->id) {
            throw new DomainException(__('No pots sol·licitar el teu propi servici.'));
        }

        if ($sollicitant->saldo_tokens < $servei->cost_tokens) {
            throw new DomainException(__('No tens prou tokens per a este servici.'));
        }

        if ($servei->intercanvis()->whereBelongsTo($sollicitant, 'sollicitant')->exists()) {
            throw new DomainException(__('Ja havies sol·licitat este servici.'));
        }

        return $servei->intercanvis()->create([
            'sollicitant_id' => $sollicitant->id,
        ]);
    }

    /**
     * Completa l'intercanvi i transferix els tokens com una única operació.
     * lockForUpdate impedix completar simultàniament el mateix intercanvi.
     * El decrement condicionat al saldo evita gastar tokens que ja no estan disponibles.
     * L’esdeveniment es publica després del commit gràcies al seu contracte.
     */
    public function completar(Intercanvi $intercanvi, User $membreActual): Intercanvi
    {
        return DB::transaction(function () use ($intercanvi, $membreActual): Intercanvi {
            $intercanviBloquejat = Intercanvi::query()
                ->with('servei')
                ->lockForUpdate()
                ->findOrFail($intercanvi->id);

            if ($intercanviBloquejat->estat !== 'pendent') {
                throw new DomainException(__('L’intercanvi no està pendent.'));
            }

            if ($intercanviBloquejat->servei->user_id !== $membreActual->id) {
                throw new DomainException(__('Només qui oferix el servici pot completar-lo.'));
            }

            $cost = $intercanviBloquejat->servei->cost_tokens;
            $tokensRestats = User::query()
                ->whereKey($intercanviBloquejat->sollicitant_id)
                ->where('saldo_tokens', '>=', $cost)
                ->decrement('saldo_tokens', $cost);

            if ($tokensRestats !== 1) {
                throw new DomainException(__('La persona sol·licitant ja no té prou tokens.'));
            }

            User::query()->whereKey($membreActual->id)->increment('saldo_tokens', $cost);
            $intercanviBloquejat->update([
                'estat' => 'completat',
                'completat_at' => now(),
            ]);

            $intercanviCompletat = $intercanviBloquejat->refresh();
            event(new IntercanviCompletat($intercanviCompletat));

            return $intercanviCompletat;
        });
    }
}
