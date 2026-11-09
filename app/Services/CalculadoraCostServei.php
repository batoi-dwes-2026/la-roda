<?php

namespace App\Services;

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
