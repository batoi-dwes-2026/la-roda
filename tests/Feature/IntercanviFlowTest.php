<?php

namespace Tests\Feature;

use App\Models\Intercanvi;
use App\Models\Servei;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class IntercanviFlowTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_requesting_external_service_creates_pending_exchange_without_moving_tokens(): void
    {
        [$oferent, $sollicitant, $servei] = $this->createExchangeContext();

        $response = $this->withSession(['demo_user_id' => $sollicitant->id])
            ->post(route('intercanvis.store', $servei));

        $response
            ->assertRedirect()
            ->assertSessionHas('status', 'Sol·licitud creada. Els tokens es transferiran en completar el servici.');
        $this->assertDatabaseHas('intercanvis', [
            'servei_id' => $servei->id,
            'sollicitant_id' => $sollicitant->id,
            'estat' => 'pendent',
        ]);
        $this->assertSame(3, $oferent->fresh()->saldo_tokens);
        $this->assertSame(2, $sollicitant->fresh()->saldo_tokens);
    }

    public function test_offer_owner_completes_exchange_and_transfers_tokens_atomically(): void
    {
        [$oferent, $sollicitant, $servei] = $this->createExchangeContext();
        $intercanvi = Intercanvi::factory()->create([
            'servei_id' => $servei->id,
            'sollicitant_id' => $sollicitant->id,
        ]);

        $response = $this->withSession(['demo_user_id' => $oferent->id])
            ->patch(route('intercanvis.complete', $intercanvi));

        $response
            ->assertRedirect()
            ->assertSessionHas('status', 'Servici completat i tokens transferits.');
        $this->assertDatabaseHas('intercanvis', [
            'id' => $intercanvi->id,
            'estat' => 'completat',
        ]);
        $this->assertSame(5, $oferent->fresh()->saldo_tokens);
        $this->assertSame(0, $sollicitant->fresh()->saldo_tokens);
    }

    public function test_member_cannot_request_own_service(): void
    {
        [$oferent, , $servei] = $this->createExchangeContext();

        $response = $this->withSession(['demo_user_id' => $oferent->id])
            ->post(route('intercanvis.store', $servei));

        $response
            ->assertRedirect()
            ->assertSessionHas('error', 'No pots sol·licitar el teu propi servici.');
        $this->assertDatabaseCount('intercanvis', 0);
    }

    public function test_non_owner_cannot_complete_exchange_or_move_tokens(): void
    {
        [$oferent, $sollicitant, $servei] = $this->createExchangeContext();
        $intercanvi = Intercanvi::factory()->create([
            'servei_id' => $servei->id,
            'sollicitant_id' => $sollicitant->id,
        ]);

        $response = $this->withSession(['demo_user_id' => $sollicitant->id])
            ->patch(route('intercanvis.complete', $intercanvi));

        $response
            ->assertRedirect()
            ->assertSessionHas('error', 'Només qui oferix el servici pot completar-lo.');
        $this->assertDatabaseHas('intercanvis', ['id' => $intercanvi->id, 'estat' => 'pendent']);
        $this->assertSame(3, $oferent->fresh()->saldo_tokens);
        $this->assertSame(2, $sollicitant->fresh()->saldo_tokens);
    }

    /** @return array{User, User, Servei} */
    private function createExchangeContext(): array
    {
        $oferent = User::factory()->create([
            'name' => 'Aina',
            'email' => 'aina@example.test',
            'saldo_tokens' => 3,
        ]);
        $sollicitant = User::factory()->create(['saldo_tokens' => 2]);
        $servei = Servei::factory()->for($oferent, 'oferent')->create(['cost_tokens' => 2]);

        return [$oferent, $sollicitant, $servei];
    }
}
