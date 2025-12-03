<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use Tests\Traits\TenantTestCase;
use App\Core\Services\TenantService;
use App\Core\Models\Tenant;
use App\Models\User;

class TenantServiceTest extends TestCase
{
    use TenantTestCase;

    /**
     * Testa que o tenant atual pode ser definido
     */
    public function test_pode_definir_tenant_atual(): void
    {
        // Arrange
        $tenant = $this->createTenant();

        // Act
        TenantService::setCurrentTenant($tenant);

        // Assert
        $this->assertEquals($tenant->id, TenantService::getCurrentTenantId());
        $this->assertTrue(TenantService::hasCurrentTenant());
    }

    /**
     * Testa que o tenant atual pode ser limpo
     */
    public function test_pode_limpar_tenant_atual(): void
    {
        // Arrange
        $tenant = $this->createTenant();
        TenantService::setCurrentTenant($tenant);

        // Act
        TenantService::clearCurrentTenant();

        // Assert
        $this->assertNull(TenantService::getCurrentTenant());
        $this->assertFalse(TenantService::hasCurrentTenant());
    }

    /**
     * Testa que verifica se um tenant é o atual
     */
    public function test_verifica_se_tenant_e_atual(): void
    {
        // Arrange
        $tenant1 = $this->createTenant();
        $tenant2 = $this->createTenant();
        TenantService::setCurrentTenant($tenant1);

        // Assert
        $this->assertTrue(TenantService::isCurrentTenant($tenant1));
        $this->assertTrue(TenantService::isCurrentTenant($tenant1->id));
        $this->assertFalse(TenantService::isCurrentTenant($tenant2));
        $this->assertFalse(TenantService::isCurrentTenant($tenant2->id));
    }

    /**
     * Testa que obtém tenant do usuário autenticado
     */
    public function test_obtem_tenant_do_usuario_autenticado(): void
    {
        // Arrange
        $tenant = $this->createTenant();
        $user = $this->createUser($tenant);
        $this->actingAs($user);

        // Act
        $currentTenant = TenantService::getCurrentTenant();

        // Assert
        $this->assertNotNull($currentTenant);
        $this->assertEquals($tenant->id, $currentTenant->id);
    }
}

