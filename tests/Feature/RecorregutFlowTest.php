<?php

namespace Tests\Feature;

use Tests\TestCase;

class RecorregutFlowTest extends TestCase
{
    public function test_default_request_renders_the_complete_flow_and_response(): void
    {
        $this->get('/recorregut')
            ->assertOk()
            ->assertSeeText("Recorregut d'una petició Laravel")
            ->assertSeeText('Hola, alumnat!');
    }

    public function test_query_parameter_reaches_the_service_and_html_response(): void
    {
        $this->get('/recorregut?nom=Aina')
            ->assertOk()
            ->assertSeeText('Hola, Aina!')
            ->assertSeeText('Nom rebut: Aina');
    }

    public function test_invalid_query_parameter_is_rejected(): void
    {
        $this->get('/recorregut?nom%5B%5D=Aina')
            ->assertSessionHasErrors('nom');
    }
}
