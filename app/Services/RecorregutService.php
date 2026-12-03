<?php

namespace App\Services;

/**
 * Exemple de lògica independent d’HTTP: rep un nom i retorna dades per a la vista.
 */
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
