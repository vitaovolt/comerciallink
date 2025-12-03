# 🧪 Guia de Teste - Isolamento Multitenant

## ✅ Dados Criados

### Tenant 1: Empresa ABC (ID: 1)
- **Usuários:**
  - João Silva (joao@empresa-abc.com) - Admin
  - Maria Santos (maria@empresa-abc.com) - Usuário comum
- **Senha:** `password123`

### Tenant 2: Empresa XYZ (ID: 2)
- **Usuários:**
  - Pedro Oliveira (pedro@empresa-xyz.com) - Admin
  - Ana Costa (ana@empresa-xyz.com) - Usuário comum
- **Senha:** `password123`

---

## 📋 Passo a Passo para Testar

### **PASSO 1: Verificar Dados Criados**

Execute no terminal:
```bash
php artisan tinker
```

Depois execute dentro do tinker:
```php
// Ver todos os tenants
\App\Core\Models\Tenant::all();

// Ver todos os usuários
\App\Models\User::all();

// Ver todos os usuários com seus tenants
\App\Models\User::with('tenant')->get();
```

**Resultado esperado:** Você deve ver 2 tenants e 4 usuários.

---

### **PASSO 2: Testar Isolamento - Simular Login do Tenant 1**

No tinker, execute:
```php
// Simular login do usuário do Tenant 1
$user1 = \App\Models\User::where('email', 'joao@empresa-abc.com')->first();
auth()->login($user1);

// Ver qual tenant está ativo
echo "Usuário logado: " . auth()->user()->name . "\n";
echo "Tenant ID: " . auth()->user()->tenant_id . "\n";
echo "Tenant: " . auth()->user()->tenant->name . "\n";

// Tentar buscar TODOS os usuários (deve retornar apenas do Tenant 1)
$users = \App\Models\User::all();
echo "\nUsuários visíveis (deve ser apenas do Tenant 1):\n";
foreach ($users as $user) {
    echo "- {$user->name} (Tenant: {$user->tenant->name})\n";
}
```

**Resultado esperado:** Deve mostrar apenas os 2 usuários do Tenant 1 (João e Maria).

---

### **PASSO 3: Testar Isolamento - Simular Login do Tenant 2**

No tinker, execute:
```php
// Fazer logout
auth()->logout();

// Simular login do usuário do Tenant 2
$user2 = \App\Models\User::where('email', 'pedro@empresa-xyz.com')->first();
auth()->login($user2);

// Ver qual tenant está ativo
echo "Usuário logado: " . auth()->user()->name . "\n";
echo "Tenant ID: " . auth()->user()->tenant_id . "\n";
echo "Tenant: " . auth()->user()->tenant->name . "\n";

// Tentar buscar TODOS os usuários (deve retornar apenas do Tenant 2)
$users = \App\Models\User::all();
echo "\nUsuários visíveis (deve ser apenas do Tenant 2):\n";
foreach ($users as $user) {
    echo "- {$user->name} (Tenant: {$user->tenant->name})\n";
}
```

**Resultado esperado:** Deve mostrar apenas os 2 usuários do Tenant 2 (Pedro e Ana).

---

### **PASSO 4: Testar Sem Autenticação (Sem Isolamento)**

No tinker, execute:
```php
// Fazer logout
auth()->logout();

// Tentar buscar TODOS os usuários SEM estar autenticado
$users = \App\Models\User::all();
echo "Usuários visíveis SEM autenticação:\n";
foreach ($users as $user) {
    echo "- {$user->name} (Tenant ID: {$user->tenant_id})\n";
}
```

**Resultado esperado:** Pode mostrar todos os usuários ou nenhum, dependendo da configuração do Global Scope.

---

### **PASSO 5: Testar Bypass do Isolamento (Admin)**

No tinker, execute:
```php
// Login como admin do Tenant 1
$admin = \App\Models\User::where('email', 'joao@empresa-abc.com')->first();
auth()->login($admin);

// Buscar SEM o scope de tenant (bypass)
$allUsers = \App\Models\User::withoutTenantScope()->get();
echo "Todos os usuários (bypass do isolamento):\n";
foreach ($allUsers as $user) {
    echo "- {$user->name} (Tenant: {$user->tenant->name})\n";
}
```

**Resultado esperado:** Deve mostrar TODOS os 4 usuários de ambos os tenants.

---

### **PASSO 6: Testar Relacionamentos**

No tinker, execute:
```php
// Login como usuário do Tenant 1
$user = \App\Models\User::where('email', 'joao@empresa-abc.com')->first();
auth()->login($user);

// Ver tenant do usuário
$tenant = auth()->user()->tenant;
echo "Tenant do usuário logado:\n";
echo "- Nome: {$tenant->name}\n";
echo "- Slug: {$tenant->slug}\n";
echo "- Ativo: " . ($tenant->active ? 'Sim' : 'Não') . "\n";
echo "- Em Trial: " . ($tenant->isOnTrial() ? 'Sim' : 'Não') . "\n";

// Ver assinatura do tenant
$subscription = $tenant->subscriptions->first();
if ($subscription) {
    echo "\nAssinatura:\n";
    echo "- Plano: {$subscription->plan}\n";
    echo "- Status: {$subscription->status}\n";
    echo "- Trial até: {$subscription->trial_ends_at}\n";
}
```

**Resultado esperado:** Deve mostrar os dados do Tenant 1 e sua assinatura.

---

## ✅ Checklist de Validação

- [ ] **PASSO 1:** Conseguiu ver 2 tenants e 4 usuários?
- [ ] **PASSO 2:** Ao logar como Tenant 1, viu apenas 2 usuários (João e Maria)?
- [ ] **PASSO 3:** Ao logar como Tenant 2, viu apenas 2 usuários (Pedro e Ana)?
- [ ] **PASSO 4:** Sem autenticação, o comportamento está correto?
- [ ] **PASSO 5:** Conseguiu fazer bypass e ver todos os usuários?
- [ ] **PASSO 6:** Os relacionamentos funcionaram corretamente?

---

## 🎯 O que Validar

1. **Isolamento Funciona:** Cada tenant só vê seus próprios dados
2. **Global Scope Ativo:** O filtro automático está funcionando
3. **Bypass Funciona:** É possível acessar todos os dados quando necessário
4. **Relacionamentos:** Tenant → Users e Tenant → Subscriptions funcionam

---

## 🐛 Se Algo Não Funcionar

### Problema: Vejo todos os usuários mesmo logado
**Solução:** Verificar se o Trait `BelongsToTenant` está sendo usado nos models que precisam de isolamento.

### Problema: Não vejo nenhum usuário
**Solução:** Verificar se o Global Scope está configurado corretamente e se o usuário tem `tenant_id`.

### Problema: Erro ao acessar relacionamento
**Solução:** Verificar se os models têm os relacionamentos configurados corretamente.

---

**Boa sorte com os testes! 🚀**







