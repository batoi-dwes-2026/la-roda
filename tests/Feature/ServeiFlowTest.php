<?php

namespace Tests\Feature;

use App\Models\Intercanvi;
use App\Models\Servei;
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

    public function test_spanish_creation_form_renders_localized_fields(): void
    {
        $oferent = $this->createDemoOfferer();

        $this->actingAs($oferent)
            ->get(route('serveis.create', ['lang' => 'es']))
            ->assertOk()
            ->assertSeeText('¿Qué puedes compartir?')
            ->assertSeeText('Título del servicio')
            ->assertSeeText('Publicar servicio')
            ->assertSee('action="'.route('serveis.store').'"', false);
    }

    public function test_unsupported_creation_locale_falls_back_to_valencian(): void
    {
        $oferent = $this->createDemoOfferer();

        $this->actingAs($oferent)
            ->get(route('serveis.create', ['lang' => 'de']))
            ->assertOk()
            ->assertSeeText('Què pots compartir?')
            ->assertSeeText('Publicar servici');
    }

    public function test_creation_form_remembers_the_selected_language_without_a_query_parameter(): void
    {
        $oferent = $this->createDemoOfferer();
        $this->actingAs($oferent)
            ->get(route('serveis.create', ['lang' => 'es']))
            ->assertOk();

        $this->get(route('serveis.create'))
            ->assertOk()
            ->assertSeeText('Publicar servicio');
    }

    public function test_unsupported_language_does_not_replace_the_session_preference(): void
    {
        $oferent = $this->createDemoOfferer();

        $this->actingAs($oferent)
            ->withSession(['idioma_serveis' => 'es'])
            ->get(route('serveis.create', ['lang' => 'de']))
            ->assertOk()
            ->assertSeeText('Publicar servicio')
            ->assertSessionHas('idioma_serveis', 'es');
    }

    public function test_selecting_valencian_replaces_the_spanish_preference(): void
    {
        $oferent = $this->createDemoOfferer();

        $this->actingAs($oferent)
            ->withSession(['idioma_serveis' => 'es'])
            ->get(route('serveis.create', ['lang' => 'ca']))
            ->assertOk()
            ->assertSeeText('Publicar servici')
            ->assertSessionHas('idioma_serveis', 'ca');
    }

    public function test_spanish_validation_displays_the_error_and_does_not_publish(): void
    {
        $oferent = $this->createDemoOfferer();
        $payload = $this->validServicePayload();
        $payload['duracio_minuts'] = 241;

        $this->actingAs($oferent)
            ->withSession(['idioma_serveis' => 'es'])
            ->from(route('serveis.create'))
            ->followingRedirects()
            ->post(route('serveis.store'), $payload)
            ->assertOk()
            ->assertSeeText('La duración máxima es de 240 minutos.')
            ->assertSeeText('Publicar servicio');

        $this->assertDatabaseCount('serveis', 0);
    }

    public function test_spanish_submission_displays_confirmation_and_persists_the_same_values(): void
    {
        $oferent = $this->createDemoOfferer();

        $this->actingAs($oferent)
            ->withSession(['idioma_serveis' => 'es'])
            ->followingRedirects()
            ->post(route('serveis.store'), $this->validServicePayload())
            ->assertOk()
            ->assertSeeText('El servicio se ha publicado correctamente.');

        $this->assertDatabaseHas('serveis', [
            'titol' => 'Taller avançat de pa',
            'categoria' => 'benestar',
            'duracio_minuts' => 120,
            'cost_tokens' => 2,
        ]);
    }

    public function test_creation_and_editing_pages_render_the_shared_service_form(): void
    {
        $oferent = $this->createDemoOfferer();
        $servei = Servei::factory()->for($oferent, 'oferent')->create([
            'titol' => 'Conversa en valencià',
        ]);

        $this->actingAs($oferent)
            ->get(route('serveis.create'))
            ->assertOk()
            ->assertSeeText('Publicar servici')
            ->assertSee('name="titol"', false);

        $this->actingAs($oferent)
            ->get(route('serveis.edit', $servei))
            ->assertOk()
            ->assertViewIs('serveis.edit')
            ->assertSeeText('Guardar canvis')
            ->assertSee('name="_method" value="PUT"', false)
            ->assertSee('value="Conversa en valencià"', false);
    }

    public function test_owner_catalogue_renders_edit_and_delete_controls(): void
    {
        $oferent = $this->createDemoOfferer();
        $servei = Servei::factory()->for($oferent, 'oferent')->create();

        $this->actingAs($oferent)
            ->get(route('cataleg'))
            ->assertOk()
            ->assertSee(route('serveis.edit', $servei), false)
            ->assertSee(route('serveis.destroy', $servei), false)
            ->assertSee('name="_method" value="DELETE"', false);
    }

    public function test_owner_updates_complete_service_resource_with_put(): void
    {
        $oferent = $this->createDemoOfferer();
        $servei = Servei::factory()->for($oferent, 'oferent')->create([
            'titol' => 'Conversa en anglés',
            'duracio_minuts' => 60,
            'cost_tokens' => 1,
        ]);

        $response = $this->actingAs($oferent)
            ->put(route('serveis.update', $servei), $this->validServicePayload());

        $response
            ->assertRedirectToRoute('cataleg')
            ->assertSessionHas('status', 'El servici s’ha actualitzat correctament.');
        $this->assertDatabaseHas('serveis', [
            'id' => $servei->id,
            'titol' => 'Taller avançat de pa',
            'duracio_minuts' => 120,
            'cost_tokens' => 2,
        ]);
    }

    public function test_invalid_update_keeps_previous_service_data(): void
    {
        $oferent = $this->createDemoOfferer();
        $servei = Servei::factory()->for($oferent, 'oferent')->create([
            'titol' => 'Conversa en anglés',
            'duracio_minuts' => 60,
            'cost_tokens' => 1,
        ]);
        $payload = $this->validServicePayload();
        $payload['duracio_minuts'] = 241;

        $response = $this->actingAs($oferent)
            ->from(route('serveis.edit', $servei))
            ->put(route('serveis.update', $servei), $payload);

        $response
            ->assertRedirect(route('serveis.edit', $servei))
            ->assertSessionHasErrors([
                'duracio_minuts' => 'La duració màxima és de 240 minuts.',
            ]);
        $this->assertDatabaseHas('serveis', [
            'id' => $servei->id,
            'titol' => 'Conversa en anglés',
            'duracio_minuts' => 60,
            'cost_tokens' => 1,
        ]);
    }

    public function test_non_owner_cannot_edit_update_or_delete_service(): void
    {
        $oferent = $this->createDemoOfferer();
        $altreMembre = User::factory()->create();
        $servei = Servei::factory()->for($oferent, 'oferent')->create([
            'titol' => 'Conversa en anglés',
        ]);

        $this->actingAs($altreMembre)
            ->get(route('serveis.edit', $servei))
            ->assertForbidden();
        $this->actingAs($altreMembre)
            ->put(route('serveis.update', $servei), $this->validServicePayload())
            ->assertForbidden();
        $this->actingAs($altreMembre)
            ->delete(route('serveis.destroy', $servei))
            ->assertForbidden();

        $this->assertDatabaseHas('serveis', [
            'id' => $servei->id,
            'titol' => 'Conversa en anglés',
        ]);
    }

    public function test_owner_deletes_service_without_exchanges(): void
    {
        $oferent = $this->createDemoOfferer();
        $servei = Servei::factory()->for($oferent, 'oferent')->create();

        $response = $this->actingAs($oferent)
            ->delete(route('serveis.destroy', $servei));

        $response
            ->assertRedirectToRoute('cataleg')
            ->assertSessionHas('status', 'El servici s’ha eliminat correctament.');
        $this->assertDatabaseMissing('serveis', ['id' => $servei->id]);
    }

    public function test_service_with_exchanges_cannot_be_deleted(): void
    {
        $oferent = $this->createDemoOfferer();
        $servei = Servei::factory()->for($oferent, 'oferent')->create();
        $intercanvi = Intercanvi::factory()->for($servei)->create();

        $response = $this->actingAs($oferent)
            ->delete(route('serveis.destroy', $servei));

        $response
            ->assertRedirect()
            ->assertSessionHas('error', 'No pots eliminar un servici que ja té intercanvis.');
        $this->assertModelExists($servei);
        $this->assertModelExists($intercanvi);
    }

    public function test_guest_cannot_access_service_maintenance_routes(): void
    {
        $servei = Servei::factory()->for(User::factory(), 'oferent')->create();

        $this->get(route('serveis.edit', $servei))->assertRedirectToRoute('login');
        $this->put(route('serveis.update', $servei), $this->validServicePayload())
            ->assertRedirectToRoute('login');
        $this->delete(route('serveis.destroy', $servei))->assertRedirectToRoute('login');
    }

    public function test_missing_service_returns_404_before_maintenance(): void
    {
        $oferent = $this->createDemoOfferer();

        $this->actingAs($oferent)
            ->get('/serveis/999999/editar')
            ->assertNotFound();
    }

    private function createDemoOfferer(): User
    {
        return User::factory()->create([
            'name' => 'Aina',
            'email' => 'aina@example.test',
        ]);
    }

    /** @return array{titol: string, descripcio: string, categoria: string, duracio_minuts: int} */
    private function validServicePayload(): array
    {
        return [
            'titol' => 'Taller avançat de pa',
            'descripcio' => 'Prepararem massa mare i controlarem cada fase de la fermentació.',
            'categoria' => 'benestar',
            'duracio_minuts' => 120,
        ];
    }
}
