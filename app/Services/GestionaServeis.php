<?php

namespace App\Services;

use App\Models\Servei;
use DomainException;

/**
 * Agrupa les regles d’actualització i eliminació, separades de les respostes HTTP.
 * La calculadora arriba pel constructor mitjançant la injecció de dependències.
 */
class GestionaServeis
{
    public function __construct(private CalculadoraCostServei $calculadoraCost) {}

    /**
     * @param  array{titol: string, descripcio: string, categoria: string, duracio_minuts: int|string}  $dades
     */
    public function actualitzar(Servei $servei, array $dades): Servei
    {
        $dades['duracio_minuts'] = (int) $dades['duracio_minuts'];
        $dades['cost_tokens'] = $this->calculadoraCost->calcular($dades['duracio_minuts']);
        $servei->update($dades);

        return $servei->refresh();
    }

    public function eliminar(Servei $servei): void
    {
        if ($servei->intercanvis()->exists()) {
            throw new DomainException(__('No pots eliminar un servici que ja té intercanvis.'));
        }

        $servei->delete();
    }
}
