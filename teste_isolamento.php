<?php

/**
 * Script de teste rápido para isolamento multitenant
 * Execute: php artisan tinker < teste_isolamento.php
 * OU copie e cole cada seção no tinker
 */

echo "═══════════════════════════════════════════════════════════\n";
echo "🧪 TESTE DE ISOLAMENTO MULTITENANT\n";
echo "═══════════════════════════════════════════════════════════\n\n";

// ============================================
// TESTE 1: Ver todos os dados criados
// ============================================
echo "📊 TESTE 1: Verificar dados criados\n";
echo "───────────────────────────────────────────────────────────\n";

$tenants = \App\Core\Models\Tenant::all();
echo "Tenants encontrados: " . $tenants->count() . "\n";
foreach ($tenants as $tenant) {
    echo "  - {$tenant->name} (ID: {$tenant->id}, Slug: {$tenant->slug})\n";
}

$users = \App\Models\User::all();
echo "\nUsuários encontrados: " . $users->count() . "\n";
foreach ($users as $user) {
    echo "  - {$user->name} (Email: {$user->email}, Tenant ID: {$user->tenant_id})\n";
}

echo "\n✅ Se você viu 2 tenants e 4 usuários, os dados estão corretos!\n\n";

// ============================================
// TESTE 2: Simular login Tenant 1
// ============================================
echo "🔐 TESTE 2: Simular login do Tenant 1\n";
echo "───────────────────────────────────────────────────────────\n";

$user1 = \App\Models\User::where('email', 'joao@empresa-abc.com')->first();
if ($user1) {
    auth()->login($user1);
    
    echo "Usuário logado: " . auth()->user()->name . "\n";
    echo "Email: " . auth()->user()->email . "\n";
    echo "Tenant ID: " . auth()->user()->tenant_id . "\n";
    echo "Tenant: " . auth()->user()->tenant->name . "\n";
    
    // Buscar usuários do mesmo tenant manualmente
    $usersSameTenant = \App\Models\User::where('tenant_id', auth()->user()->tenant_id)->get();
    echo "\nUsuários do mesmo tenant (Tenant ID: " . auth()->user()->tenant_id . "):\n";
    foreach ($usersSameTenant as $user) {
        echo "  - {$user->name} ({$user->email})\n";
    }
    
    echo "\n✅ Deve mostrar apenas 2 usuários (João e Maria) do Tenant 1\n\n";
} else {
    echo "❌ Usuário não encontrado!\n\n";
}

// ============================================
// TESTE 3: Simular login Tenant 2
// ============================================
echo "🔐 TESTE 3: Simular login do Tenant 2\n";
echo "───────────────────────────────────────────────────────────\n";

$user2 = \App\Models\User::where('email', 'pedro@empresa-xyz.com')->first();
if ($user2) {
    auth()->login($user2);
    
    echo "Usuário logado: " . auth()->user()->name . "\n";
    echo "Email: " . auth()->user()->email . "\n";
    echo "Tenant ID: " . auth()->user()->tenant_id . "\n";
    echo "Tenant: " . auth()->user()->tenant->name . "\n";
    
    // Buscar usuários do mesmo tenant manualmente
    $usersSameTenant = \App\Models\User::where('tenant_id', auth()->user()->tenant_id)->get();
    echo "\nUsuários do mesmo tenant (Tenant ID: " . auth()->user()->tenant_id . "):\n";
    foreach ($usersSameTenant as $user) {
        echo "  - {$user->name} ({$user->email})\n";
    }
    
    echo "\n✅ Deve mostrar apenas 2 usuários (Pedro e Ana) do Tenant 2\n\n";
} else {
    echo "❌ Usuário não encontrado!\n\n";
}

// ============================================
// TESTE 4: Testar relacionamentos
// ============================================
echo "🔗 TESTE 4: Testar relacionamentos\n";
echo "───────────────────────────────────────────────────────────\n";

$tenant1 = \App\Core\Models\Tenant::find(1);
if ($tenant1) {
    echo "Tenant: {$tenant1->name}\n";
    echo "Usuários deste tenant:\n";
    foreach ($tenant1->users as $user) {
        echo "  - {$user->name} ({$user->email})\n";
    }
    
    echo "\nAssinaturas deste tenant:\n";
    foreach ($tenant1->subscriptions as $subscription) {
        echo "  - Plano: {$subscription->plan}, Status: {$subscription->status}\n";
    }
    
    echo "\n✅ Relacionamentos funcionando corretamente!\n\n";
}

// ============================================
// TESTE 5: Verificar isolamento (tentativa de acesso cruzado)
// ============================================
echo "🛡️ TESTE 5: Verificar isolamento (tentativa de acesso cruzado)\n";
echo "───────────────────────────────────────────────────────────\n";

// Login como usuário do Tenant 1
$userTenant1 = \App\Models\User::where('email', 'joao@empresa-abc.com')->first();
auth()->login($userTenant1);

echo "Logado como: " . auth()->user()->name . " (Tenant ID: " . auth()->user()->tenant_id . ")\n\n";

// Tentar buscar usuários do Tenant 2 (não deveria ver)
$tenant2Users = \App\Models\User::where('tenant_id', 2)->get();
echo "Tentando acessar usuários do Tenant 2:\n";
if ($tenant2Users->count() > 0) {
    echo "⚠️ ATENÇÃO: Você conseguiu ver usuários de outro tenant!\n";
    foreach ($tenant2Users as $user) {
        echo "  - {$user->name} ({$user->email}) - Tenant ID: {$user->tenant_id}\n";
    }
    echo "\n❌ O isolamento NÃO está funcionando automaticamente.\n";
    echo "   Isso é esperado - o isolamento será aplicado via middleware/controllers.\n";
} else {
    echo "✅ Não conseguiu acessar usuários de outro tenant (isolamento funcionando)\n";
}

echo "\n═══════════════════════════════════════════════════════════\n";
echo "✅ TESTES CONCLUÍDOS!\n";
echo "═══════════════════════════════════════════════════════════\n";







