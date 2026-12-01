<?php

namespace Tests\Feature\Policies;

use App\Models\Intercanvi;
use App\Models\Servei;
use App\Models\User;
use App\Policies\IntercanviPolicy;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class IntercanviPolicyTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_offer_owner_can_complete_exchange(): void
    {
        [$oferent, , $intercanvi] = $this->createPolicyContext();

        $this->assertTrue((new IntercanviPolicy)->complete($oferent, $intercanvi));
    }

    public function test_requester_cannot_complete_exchange(): void
    {
        [, $sollicitant, $intercanvi] = $this->createPolicyContext();

        $this->assertFalse((new IntercanviPolicy)->complete($sollicitant, $intercanvi));
    }

    public function test_unrelated_member_cannot_complete_exchange(): void
    {
        [, , $intercanvi] = $this->createPolicyContext();
        $altreMembre = User::factory()->create();

        $this->assertFalse((new IntercanviPolicy)->complete($altreMembre, $intercanvi));
    }

    /** @return array{User, User, Intercanvi} */
    private function createPolicyContext(): array
    {
        $oferent = User::factory()->create();
        $sollicitant = User::factory()->create();
        $servei = Servei::factory()->for($oferent, 'oferent')->create();
        $intercanvi = Intercanvi::factory()->for($servei)->for($sollicitant, 'sollicitant')->create();

        return [$oferent, $sollicitant, $intercanvi];
    }
}
