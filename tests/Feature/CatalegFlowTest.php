<?php

namespace Tests\Feature;

use App\Models\Servei;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class CatalegFlowTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_seeded_services_are_rendered_from_the_database(): void
    {
        $this->seed();

        $this->get(route('cataleg'))
            ->assertOk()
            ->assertSeeText('3 habilitats')
            ->assertSeeText('Posada a punt de bicicletes')
            ->assertSeeText('Aina');

        $this->assertDatabaseCount('serveis', 3);
    }

    public function test_inactive_services_are_not_shown_in_the_catalogue(): void
    {
        User::factory()->create([
            'name' => 'Aina',
            'email' => 'aina@example.test',
        ]);
        $serveiInactiu = Servei::factory()->create([
            'titol' => 'Servici privat',
            'actiu' => false,
        ]);

        $this->get(route('cataleg'))
            ->assertOk()
            ->assertDontSeeText($serveiInactiu->titol);
    }
}
