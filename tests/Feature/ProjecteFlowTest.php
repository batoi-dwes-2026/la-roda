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
            ->assertSeeText('Publicar un servici')
            ->assertSeeText('Gestionar un intercanvi')
            ->assertSee(route('recorregut', ['nom' => 'Aina']), false);
    }
}
