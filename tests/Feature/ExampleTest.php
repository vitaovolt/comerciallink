<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        // A rota '/' pode redirecionar para login se não autenticado
        $response = $this->get('/');

        // Pode ser 200 (se não requer auth) ou 302 (redirect para login)
        $this->assertContains($response->status(), [200, 302]);
    }
}
