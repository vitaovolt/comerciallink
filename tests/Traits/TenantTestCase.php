<?php

namespace Tests\Traits;

use App\Core\Models\Tenant;
use App\Models\User;
use App\Core\Services\TenantService;
use Illuminate\Foundation\Testing\RefreshDatabase;

trait TenantTestCase
{
    use RefreshDatabase;

    /**
     * Cria um tenant para testes
     */
    protected function createTenant(array $attributes = []): Tenant
    {
        $tenant = Tenant::factory()->create($attributes);
        
        // Criar subscription ativa automaticamente para o tenant
        $this->createActiveSubscription($tenant);
        
        return $tenant;
    }

    /**
     * Cria uma subscription ativa para um tenant
     */
    protected function createActiveSubscription(Tenant $tenant, string $status = 'trial'): \App\Core\Models\Subscription
    {
        return \App\Core\Models\Subscription::create([
            'tenant_id' => $tenant->id,
            'plan' => 'basic',
            'status' => $status,
            'trial_ends_at' => $status === 'trial' ? now()->addDays(14) : null,
            'expires_at' => $status === 'active' ? now()->addMonth() : null,
        ]);
    }

    /**
     * Ativa um módulo para um tenant
     */
    protected function activateModuleForTenant(Tenant $tenant, string $moduleSlug): void
    {
        $module = \App\Core\Models\Module::where('slug', $moduleSlug)->first();
        
        if (!$module) {
            // Criar módulo se não existir (útil para testes)
            $module = \App\Core\Models\Module::create([
                'name' => ucfirst($moduleSlug),
                'slug' => $moduleSlug,
                'description' => "Módulo {$moduleSlug}",
                'icon' => 'cube',
                'order' => 1,
                'active' => true,
            ]);
        }

        // Ativar módulo para o tenant
        $tenant->modules()->syncWithoutDetaching([
            $module->id => [
                'active' => true,
                'expires_at' => null, // Permanente
            ],
        ]);
    }

    /**
     * Cria um usuário para testes
     */
    protected function createUser(?Tenant $tenant = null, array $attributes = []): User
    {
        if (!$tenant) {
            $tenant = $this->createTenant();
        }

        return User::factory()->create(array_merge([
            'tenant_id' => $tenant->id,
        ], $attributes));
    }

    /**
     * Autentica como um usuário e define o tenant atual
     */
    protected function actingAsUser(?User $user = null, ?Tenant $tenant = null, array $modules = []): User
    {
        if (!$user) {
            $user = $this->createUser($tenant);
        }

        $this->actingAs($user);
        
        // Define o tenant atual no TenantService
        if ($user->tenant_id) {
            $tenant = $tenant ?? $user->tenant;
            TenantService::setCurrentTenant($tenant);
            
            // Ativar módulos se fornecidos
            foreach ($modules as $moduleSlug) {
                $this->activateModuleForTenant($tenant, $moduleSlug);
            }
        }

        return $user;
    }

    /**
     * Define o tenant atual sem autenticar
     */
    protected function setCurrentTenant(Tenant $tenant): void
    {
        TenantService::setCurrentTenant($tenant);
    }

    /**
     * Limpa o tenant atual
     */
    protected function clearCurrentTenant(): void
    {
        TenantService::clearCurrentTenant();
    }
}

