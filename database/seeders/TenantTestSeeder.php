<?php

namespace Database\Seeders;

use App\Core\Models\Subscription;
use App\Core\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TenantTestSeeder extends Seeder
{
    /**
     * Seed the application's database com dados de teste para multitenancy.
     */
    public function run(): void
    {
        // Limpar dados existentes para recriar
        User::whereNotNull('tenant_id')->delete();
        Subscription::truncate();
        Tenant::truncate();

        // ============================================
        // TENANT 1: Empresa ABC
        // ============================================
        $tenant1 = Tenant::create([
            'name' => 'Empresa ABC',
            'slug' => 'empresa-abc',
            'active' => true,
            'trial_ends_at' => now()->addDays(14), // Trial de 14 dias
        ]);

        echo "✅ Tenant 1 criado: {$tenant1->name} (ID: {$tenant1->id})\n";

        // Usuário admin do Tenant 1
        $user1 = User::create([
            'name' => 'João Silva',
            'email' => 'joao@empresa-abc.com',
            'username' => 'joao.silva',
            'password' => Hash::make('password123'),
            'tenant_id' => $tenant1->id,
            'is_admin' => true,
        ]);

        echo "✅ Usuário 1 criado: {$user1->name} (Email: {$user1->email}, Tenant ID: {$user1->tenant_id})\n";

        // Usuário comum do Tenant 1
        $user2 = User::create([
            'name' => 'Maria Santos',
            'email' => 'maria@empresa-abc.com',
            'username' => 'maria.santos',
            'password' => Hash::make('password123'),
            'tenant_id' => $tenant1->id,
            'is_admin' => false,
        ]);

        echo "✅ Usuário 2 criado: {$user2->name} (Email: {$user2->email}, Tenant ID: {$user2->tenant_id})\n";

        // Assinatura do Tenant 1
        $subscription1 = Subscription::create([
            'tenant_id' => $tenant1->id,
            'plan' => 'basic',
            'status' => 'trial',
            'trial_ends_at' => now()->addDays(14),
        ]);

        echo "✅ Assinatura 1 criada para Tenant 1 (Status: {$subscription1->status})\n\n";

        // ============================================
        // TENANT 2: Empresa XYZ
        // ============================================
        $tenant2 = Tenant::create([
            'name' => 'Empresa XYZ',
            'slug' => 'empresa-xyz',
            'active' => true,
            'trial_ends_at' => now()->addDays(7), // Trial de 7 dias
        ]);

        echo "✅ Tenant 2 criado: {$tenant2->name} (ID: {$tenant2->id})\n";

        // Usuário admin do Tenant 2
        $user3 = User::create([
            'name' => 'Pedro Oliveira',
            'email' => 'pedro@empresa-xyz.com',
            'username' => 'pedro.oliveira',
            'password' => Hash::make('password123'),
            'tenant_id' => $tenant2->id,
            'is_admin' => true,
        ]);

        echo "✅ Usuário 3 criado: {$user3->name} (Email: {$user3->email}, Tenant ID: {$user3->tenant_id})\n";

        // Usuário comum do Tenant 2
        $user4 = User::create([
            'name' => 'Ana Costa',
            'email' => 'ana@empresa-xyz.com',
            'username' => 'ana.costa',
            'password' => Hash::make('password123'),
            'tenant_id' => $tenant2->id,
            'is_admin' => false,
        ]);

        echo "✅ Usuário 4 criado: {$user4->name} (Email: {$user4->email}, Tenant ID: {$user4->tenant_id})\n";

        // Assinatura do Tenant 2
        $subscription2 = Subscription::create([
            'tenant_id' => $tenant2->id,
            'plan' => 'premium',
            'status' => 'trial',
            'trial_ends_at' => now()->addDays(7),
        ]);

        echo "✅ Assinatura 2 criada para Tenant 2 (Status: {$subscription2->status})\n\n";

        // ============================================
        // RESUMO
        // ============================================
        echo "═══════════════════════════════════════════════════════════\n";
        echo "📊 RESUMO DOS DADOS CRIADOS:\n";
        echo "═══════════════════════════════════════════════════════════\n";
        echo "Tenants: " . Tenant::count() . "\n";
        echo "Users: " . User::count() . "\n";
        echo "Subscriptions: " . Subscription::count() . "\n\n";

        echo "🔑 CREDENCIAIS DE TESTE:\n";
        echo "═══════════════════════════════════════════════════════════\n";
        echo "TENANT 1 (Empresa ABC):\n";
        echo "  - Email: joao@empresa-abc.com\n";
        echo "  - Senha: password123\n";
        echo "  - Tenant ID: {$tenant1->id}\n\n";
        echo "TENANT 2 (Empresa XYZ):\n";
        echo "  - Email: pedro@empresa-xyz.com\n";
        echo "  - Senha: password123\n";
        echo "  - Tenant ID: {$tenant2->id}\n";
        echo "═══════════════════════════════════════════════════════════\n";
    }
}
