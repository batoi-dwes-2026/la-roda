<?php

namespace Tests\Feature\Policies;

use App\Models\Servei;
use App\Models\User;
use App\Policies\ServeiPolicy;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ServeiPolicyTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_owner_can_update_and_delete_service(): void
    {
        $oferent = User::factory()->create();
        $servei = Servei::factory()->for($oferent, 'oferent')->create();
        $policy = new ServeiPolicy;

        $this->assertTrue($policy->update($oferent, $servei));
        $this->assertTrue($policy->delete($oferent, $servei));
    }

    public function test_unrelated_member_cannot_update_or_delete_service(): void
    {
        $oferent = User::factory()->create();
        $altreMembre = User::factory()->create();
        $servei = Servei::factory()->for($oferent, 'oferent')->create();
        $policy = new ServeiPolicy;

        $this->assertFalse($policy->update($altreMembre, $servei));
        $this->assertFalse($policy->delete($altreMembre, $servei));
    }
}
