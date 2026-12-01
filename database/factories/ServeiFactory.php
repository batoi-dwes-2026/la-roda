<?php

namespace Database\Factories;

use App\Models\Servei;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Servei>
 */
class ServeiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'titol' => fake()->sentence(4),
            'descripcio' => fake()->paragraph(),
            'categoria' => fake()->randomElement(array_keys(Servei::CATEGORIES)),
            'duracio_minuts' => 60,
            'cost_tokens' => 1,
            'actiu' => true,
        ];
    }
}
