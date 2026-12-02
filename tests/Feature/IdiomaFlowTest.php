<?php

namespace Tests\Feature;

use App\Mail\AvisIntercanviCompletat;
use App\Models\Servei;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class IdiomaFlowTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_language_selected_on_public_page_applies_to_every_page(): void
    {
        $this->get('/projecte?lang=es')->assertOk()->assertSee('Banco del Tiempo')->assertSee('name="lang"', false);
        $this->get('/')->assertOk()->assertSee('Compartimos tiempo,')->assertSee('<html lang="es">', false);
        $this->get('/login')->assertOk()->assertSee('Contraseña');
        $this->get('/recorregut?nom=Aina')->assertOk()->assertSee('Nombre recibido:')->assertSee('value="Aina"', false);
        $this->get('/projecte?lang=de')->assertOk()->assertSee('Banco del Tiempo');
        $this->get('/projecte?lang=ca')->assertOk()->assertSee('Banc del Temps');
        $this->get('/login')->assertOk()->assertSee('Contrasenya');
    }

    public function test_edit_form_validation_and_success_follow_selected_language(): void
    {
        $user = User::factory()->create();
        $servei = Servei::factory()->for($user, 'oferent')->create();
        $this->actingAs($user)->get('/?lang=es')->assertOk();
        $this->get(route('serveis.edit', $servei))->assertOk()->assertSee('Guardar cambios')->assertSee('Título del servicio');
        $this->put(route('serveis.update', $servei), [])->assertSessionHasErrors(['titol' => 'Indica un título para el servicio.']);
        $this->put(route('serveis.update', $servei), [
            'titol' => 'Títol escrit pel membre',
            'descripcio' => 'Descripció original escrita pel membre de la comunitat.',
            'categoria' => 'idiomes',
            'duracio_minuts' => 60,
        ])->assertRedirectToRoute('cataleg')->assertSessionHas('status', 'El servicio se ha actualizado correctamente.');
        $this->assertDatabaseHas('serveis', ['id' => $servei->id, 'titol' => 'Títol escrit pel membre', 'cost_tokens' => 1]);
        $this->get('/')->assertSee('Idiomas')->assertSee('Títol escrit pel membre');
    }

    public function test_login_errors_and_mail_are_translated(): void
    {
        $this->get('/login?lang=es')->assertOk();
        $this->post(route('login.store'), ['email' => 'absent@example.test', 'password' => 'incorrecta'])
            ->assertSessionHasErrors(['email' => 'El correo o la contraseña no son correctos.']);
        $mail = (new AvisIntercanviCompletat('Títol original'))->locale('es');
        $mail->assertSeeInHtml('Se ha completado el intercambio del servicio');
        $mail->assertSeeInHtml('Títol original');
    }

    public function test_language_is_kept_after_logout_and_on_error_pages(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/?lang=es')->assertOk()->assertCookie('idioma', 'es');
        $this->withCookie('idioma', 'es');
        $this->post(route('logout'))->assertRedirectToRoute('cataleg');
        $this->get('/login')->assertOk()->assertSee('Contraseña');
        $this->get('/pagina-inexistent')->assertNotFound()->assertSee('No hemos encontrado esta página.')->assertSee('name="lang"', false);
    }

    public function test_invalid_locale_defaults_to_valencian(): void
    {
        $this->get('/login?lang[]=es')->assertOk()->assertSee('Contrasenya');
    }
}
