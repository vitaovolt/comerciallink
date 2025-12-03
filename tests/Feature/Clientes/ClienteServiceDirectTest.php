<?php

namespace Tests\Feature\Clientes;

use Tests\TestCase;
use Tests\Traits\TenantTestCase;
use App\Models\Cliente;
use App\Core\Services\ClienteService;

/**
 * Teste direto do ClienteService (sem HTTP)
 * Para isolar se o problema é no service ou no HTTP
 */
class ClienteServiceDirectTest extends TestCase
{
    use TenantTestCase;

    /**
     * Testa se o service consegue criar cliente diretamente
     */
    public function test_service_cria_cliente_diretamente(): void
    {
        // Arrange
        $tenant = $this->createTenant();
        $user = $this->createUser($tenant);
        $this->actingAs($user);
        
        // Definir tenant no TenantService
        \App\Core\Services\TenantService::setCurrentTenant($tenant);

        // Act
        $service = new ClienteService();
        $cliente = $service->create([
            'nome' => 'Teste Direto',
            'email' => 'teste@teste.com',
        ]);

        // Assert
        $this->assertNotNull($cliente);
        $this->assertEquals('Teste Direto', $cliente->nome);
        $this->assertEquals($tenant->id, $cliente->tenant_id);
        
        // Verificar no banco
        $this->assertDatabaseHas('clientes', [
            'nome' => 'Teste Direto',
            'tenant_id' => $tenant->id,
        ]);
    }
}

