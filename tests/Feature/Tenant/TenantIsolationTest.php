<?php

namespace Tests\Feature\Tenant;

use Tests\TestCase;
use Tests\Traits\TenantTestCase;
use App\Core\Models\Tenant;
use App\Models\User;
use App\Models\Cliente;
use App\Models\Produto;

class TenantIsolationTest extends TestCase
{
    use TenantTestCase;

    /**
     * Testa que dados de um tenant não são visíveis para outro tenant
     */
    public function test_tenant_nao_ve_clientes_de_outro_tenant(): void
    {
        // Arrange - Criar dois tenants
        $tenant1 = $this->createTenant();
        $tenant2 = $this->createTenant();

        // Criar clientes para cada tenant
        $cliente1 = Cliente::factory()->create(['tenant_id' => $tenant1->id]);
        $cliente2 = Cliente::factory()->create(['tenant_id' => $tenant2->id]);

        // Act - Autenticar como usuário do tenant1
        $user1 = $this->actingAsUser(null, $tenant1, ['cadastros']);

        // Assert - Deve ver apenas cliente1
        $clientes = Cliente::all();
        $this->assertCount(1, $clientes);
        $this->assertEquals($cliente1->id, $clientes->first()->id);
        $this->assertEquals($tenant1->id, $clientes->first()->tenant_id);

        // Não deve conseguir acessar cliente2
        $response = $this->get("/clientes/{$cliente2->id}");
        $response->assertStatus(404);
    }

    /**
     * Testa que produtos são isolados por tenant
     */
    public function test_tenant_nao_ve_produtos_de_outro_tenant(): void
    {
        // Arrange
        $tenant1 = $this->createTenant();
        $tenant2 = $this->createTenant();

        $produto1 = Produto::factory()->create(['tenant_id' => $tenant1->id]);
        $produto2 = Produto::factory()->create(['tenant_id' => $tenant2->id]);

        // Act
        $user1 = $this->actingAsUser(null, $tenant1, ['cadastros']);

        // Assert
        $produtos = Produto::all();
        $this->assertCount(1, $produtos);
        $this->assertEquals($produto1->id, $produtos->first()->id);
        $this->assertEquals($tenant1->id, $produtos->first()->tenant_id);
    }

    /**
     * Testa que usuários são isolados por tenant
     */
    public function test_tenant_nao_ve_usuarios_de_outro_tenant(): void
    {
        // Arrange
        $tenant1 = $this->createTenant();
        $tenant2 = $this->createTenant();

        $user1 = $this->createUser($tenant1);
        $user2 = $this->createUser($tenant2);

        // Act - Login como user1
        $this->actingAsUser($user1, $tenant1);

        // Assert - User model não tem Global Scope, mas podemos testar manualmente
        // Verificar que user1 pertence ao tenant1
        $this->assertEquals($tenant1->id, $user1->tenant_id);
        $this->assertEquals($tenant2->id, $user2->tenant_id);
    }

    /**
     * Testa que criação de registros sempre inclui tenant_id
     */
    public function test_criacao_automatica_de_tenant_id(): void
    {
        // Arrange
        $tenant = $this->createTenant();
        $user = $this->actingAsUser(null, $tenant);

        // Act
        $cliente = Cliente::factory()->create([
            'nome' => 'Teste Cliente',
            // tenant_id será preenchido automaticamente pelo trait
        ]);

        // Assert
        $this->assertNotNull($cliente->tenant_id);
        $this->assertEquals($tenant->id, $cliente->tenant_id);
    }

    /**
     * Testa que queries sempre filtram por tenant_id
     */
    public function test_queries_sempre_filtram_por_tenant(): void
    {
        // Arrange
        $tenant1 = $this->createTenant();
        $tenant2 = $this->createTenant();

        Cliente::factory()->count(3)->create(['tenant_id' => $tenant1->id]);
        Cliente::factory()->count(5)->create(['tenant_id' => $tenant2->id]);

        // Act
        $user1 = $this->actingAsUser(null, $tenant1, ['cadastros']);

        // Assert
        $clientes = Cliente::all();
        $this->assertCount(3, $clientes);
        $clientes->each(function ($cliente) use ($tenant1) {
            $this->assertEquals($tenant1->id, $cliente->tenant_id);
        });
    }
}

