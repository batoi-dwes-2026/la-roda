<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProjecteFlowTest extends TestCase
{
    public function test_project_page_presents_scope_and_links_to_request_flow(): void
    {
        $response = $this->get(route('projecte'));

        $response
            ->assertOk()
            ->assertSeeText('La Roda')
            ->assertSeeText('D’on venim: La Roda en PHP')
            ->assertSeeText('Catàleg de servicis')
            ->assertSeeText('R3M5 · Autenticació real')
            ->assertSeeText('Publicar un servici')
            ->assertSeeText('Gestionar un intercanvi')
            ->assertSee('http://localhost:8085/projectes/banc-temps/public/', false)
            ->assertSee(route('recorregut', ['nom' => 'Aina']), false);
    }
}
