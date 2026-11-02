<?php

namespace App\Services;

class RecorregutService
{
    /**
     * @return array{nom: string, missatge: string}
     */
    public function generarResposta(string $nom): array
    {
        return [
            'nom' => $nom,
            'missatge' => "Hola, {$nom}!",
        ];
    }
}
