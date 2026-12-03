<?php

namespace App\Services;

/**
 * Regla de preus compartida per la creació i l’edició: 1 token fins a 60 minuts,
 * 2 fins a 120 i 3 per a la resta de duracions permeses pel formulari.
 */
class CalculadoraCostServei
{
    /**
     * Convertix la duració validada en els tokens acordats per La Roda.
     */
    public function calcular(int $duracioMinuts): int
    {
        if ($duracioMinuts <= 60) {
            return 1;
        }

        if ($duracioMinuts <= 120) {
            return 2;
        }

        return 3;
    }
}
