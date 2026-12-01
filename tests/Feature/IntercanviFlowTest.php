<?php

namespace Tests\Feature;

use App\Mail\AvisIntercanviCompletat;
use App\Models\Intercanvi;
use App\Models\Servei;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class IntercanviFlowTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_requesting_external_service_creates_pending_exchange_without_moving_tokens(): void
    {
        [$oferent, $sollicitant, $servei] = $this->createExchangeContext();

        $response = $this->actingAs($sollicitant)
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
        Mail::fake();

        [$oferent, $sollicitant, $servei] = $this->createExchangeContext();
        $intercanvi = Intercanvi::factory()->create([
            'servei_id' => $servei->id,
            'sollicitant_id' => $sollicitant->id,
        ]);

        $response = $this->actingAs($oferent)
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

        Mail::assertSentCount(1);
        Mail::assertSent(AvisIntercanviCompletat::class, $sollicitant->email);
    }

    public function test_member_cannot_request_own_service(): void
    {
        [$oferent, , $servei] = $this->createExchangeContext();

        $response = $this->actingAs($oferent)
            ->post(route('intercanvis.store', $servei));

        $response
            ->assertRedirect()
            ->assertSessionHas('error', 'No pots sol·licitar el teu propi servici.');
        $this->assertDatabaseCount('intercanvis', 0);
    }

    public function test_member_cannot_request_same_service_twice(): void
    {
        [, $sollicitant, $servei] = $this->createExchangeContext();
        Intercanvi::factory()->create([
            'servei_id' => $servei->id,
            'sollicitant_id' => $sollicitant->id,
        ]);

        $this->actingAs($sollicitant)
            ->post(route('intercanvis.store', $servei))
            ->assertSessionHas('error', 'Ja havies sol·licitat este servici.');

        $this->assertDatabaseCount('intercanvis', 1);
    }

    public function test_member_without_enough_tokens_cannot_request_service(): void
    {
        [, $sollicitant, $servei] = $this->createExchangeContext();
        $sollicitant->forceFill(['saldo_tokens' => 1])->save();

        $this->actingAs($sollicitant)
            ->post(route('intercanvis.store', $servei))
            ->assertSessionHas('error', 'No tens prou tokens per a este servici.');

        $this->assertDatabaseCount('intercanvis', 0);
    }

    public function test_non_owner_cannot_complete_exchange_or_move_tokens(): void
    {
        Mail::fake();

        [$oferent, $sollicitant, $servei] = $this->createExchangeContext();
        $intercanvi = Intercanvi::factory()->create([
            'servei_id' => $servei->id,
            'sollicitant_id' => $sollicitant->id,
        ]);

        $response = $this->actingAs($sollicitant)
            ->patch(route('intercanvis.complete', $intercanvi));

        $response->assertForbidden();
        $this->assertDatabaseHas('intercanvis', ['id' => $intercanvi->id, 'estat' => 'pendent']);
        $this->assertSame(3, $oferent->fresh()->saldo_tokens);
        $this->assertSame(2, $sollicitant->fresh()->saldo_tokens);

        Mail::assertNothingSent();
    }

    public function test_completion_rolls_back_when_requester_no_longer_has_enough_tokens(): void
    {
        Mail::fake();

        [$oferent, $sollicitant, $servei] = $this->createExchangeContext();
        $sollicitant->forceFill(['saldo_tokens' => 1])->save();
        $intercanvi = Intercanvi::factory()->create([
            'servei_id' => $servei->id,
            'sollicitant_id' => $sollicitant->id,
        ]);

        $this->actingAs($oferent)
            ->patch(route('intercanvis.complete', $intercanvi))
            ->assertSessionHas('error', 'La persona sol·licitant ja no té prou tokens.');

        $this->assertDatabaseHas('intercanvis', ['id' => $intercanvi->id, 'estat' => 'pendent']);
        $this->assertSame(3, $oferent->fresh()->saldo_tokens);
        $this->assertSame(1, $sollicitant->fresh()->saldo_tokens);

        Mail::assertNothingSent();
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
