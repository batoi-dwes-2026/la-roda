<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $aina = User::factory()->create([
            'name' => 'Aina',
            'email' => 'aina@example.test',
            'password' => 'demo-password',
            'saldo_tokens' => 3,
        ]);
        $biel = User::factory()->create([
            'name' => 'Biel',
            'email' => 'biel@example.test',
            'password' => 'demo-password',
            'saldo_tokens' => 2,
        ]);
        $carla = User::factory()->create([
            'name' => 'Carla',
            'email' => 'carla@example.test',
            'password' => 'demo-password',
            'saldo_tokens' => 1,
        ]);

        $serveis = [
            [$aina, 'Posada a punt de bicicletes', 'Ajuste frens, rodes i canvi perquè la bicicleta torne a circular amb seguretat.', 'reparacions', 90, 2],
            [$biel, 'Conversa en anglés', 'Una sessió pràctica per perdre la por a parlar en situacions quotidianes.', 'idiomes', 60, 1],
            [$carla, 'Iniciació al dibuix', 'T’explique proporcions i ombres amb exercicis senzills de llapis.', 'artesania', 75, 2],
        ];

        foreach ($serveis as [$oferent, $titol, $descripcio, $categoria, $duracio, $cost]) {
            $oferent->serveis()->create([
                'titol' => $titol,
                'descripcio' => $descripcio,
                'categoria' => $categoria,
                'duracio_minuts' => $duracio,
                'cost_tokens' => $cost,
            ]);
        }
    }
}
