<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_is_redirected_to_login_from_protected_form(): void
    {
        $this->get(route('serveis.create'))
            ->assertRedirectToRoute('login');
    }

    public function test_valid_credentials_authenticate_demo_user(): void
    {
        $user = User::factory()->create([
            'email' => 'aina@example.test',
            'password' => 'demo-password',
        ]);

        $this->post(route('login.store'), [
            'email' => 'aina@example.test',
            'password' => 'demo-password',
        ])->assertRedirectToRoute('cataleg');

        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_credentials_show_controlled_error(): void
    {
        User::factory()->create([
            'email' => 'aina@example.test',
            'password' => 'demo-password',
        ]);

        $this->from(route('login'))->post(route('login.store'), [
            'email' => 'aina@example.test',
            'password' => 'incorrecta',
        ])->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'Les credencials no són correctes.']);

        $this->assertGuest();
    }

    public function test_logout_invalidates_authenticated_session(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirectToRoute('cataleg');

        $this->assertGuest();
    }
}
