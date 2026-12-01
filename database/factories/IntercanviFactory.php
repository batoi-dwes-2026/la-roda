<?php

namespace Database\Factories;

use App\Models\Intercanvi;
use App\Models\Servei;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Intercanvi>
 */
class IntercanviFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'servei_id' => Servei::factory(),
            'sollicitant_id' => User::factory(),
            'estat' => 'pendent',
            'completat_at' => null,
        ];
    }
}
