<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ServeiFlowTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_valid_form_publishes_service_and_redirects_to_catalogue(): void
    {
        $oferent = $this->createDemoOfferer();

        $response = $this->actingAs($oferent)->post(route('serveis.store'), [
            'titol' => 'Taller de pa casolà',
            'descripcio' => 'Prepararem una massa senzilla i aprendrem a controlar la fermentació.',
            'categoria' => 'benestar',
            'duracio_minuts' => 120,
        ]);

        $response
            ->assertRedirectToRoute('cataleg')
            ->assertSessionHas('status', 'El servici s’ha publicat correctament.');

        $this->assertDatabaseHas('serveis', [
            'titol' => 'Taller de pa casolà',
            'duracio_minuts' => 120,
            'cost_tokens' => 2,
        ]);
    }

    public function test_invalid_duration_returns_visible_error_and_does_not_publish(): void
    {
        $oferent = $this->createDemoOfferer();

        $response = $this->actingAs($oferent)
            ->from(route('serveis.create'))
            ->post(route('serveis.store'), [
                'titol' => 'Taller de pa casolà',
                'descripcio' => 'Prepararem una massa senzilla i aprendrem a controlar la fermentació.',
                'categoria' => 'benestar',
                'duracio_minuts' => 241,
            ]);

        $response
            ->assertRedirect(route('serveis.create'))
            ->assertSessionHasErrors([
                'duracio_minuts' => 'La duració màxima és de 240 minuts.',
            ]);

        $this->assertDatabaseCount('serveis', 0);
    }

    private function createDemoOfferer(): User
    {
        return User::factory()->create([
            'name' => 'Aina',
            'email' => 'aina@example.test',
        ]);
    }
}
