# 🧪 Como Testar o Isolamento Multitenant - Guia Passo a Passo

## ✅ Dados de Teste Criados

### Tenant 1: Empresa ABC (ID: 1)
- **João Silva** - joao@empresa-abc.com (Admin)
- **Maria Santos** - maria@empresa-abc.com (Usuário)
- **Senha:** `password123`

### Tenant 2: Empresa XYZ (ID: 2)
- **Pedro Oliveira** - pedro@empresa-xyz.com (Admin)
- **Ana Costa** - ana@empresa-xyz.com (Usuário)
- **Senha:** `password123`

---

## 📋 PASSO A PASSO - Teste Manual

### **PASSO 1: Abrir o Tinker**

No terminal, execute:
```bash
php artisan tinker
```

---

### **PASSO 2: Verificar Dados Criados**

Dentro do tinker, execute:
```php
// Ver todos os tenants
\App\Core\Models\Tenant::all();

// Ver todos os usuários
\App\Models\User::all();

// Ver usuários com seus tenants
\App\Models\User::with('tenant')->get();
```

**✅ Resultado esperado:** 2 tenants e 4 usuários

---

### **PASSO 3: Testar Login do Tenant 1**

Dentro do tinker:
```php
// Login como João (Tenant 1)
$user1 = \App\Models\User::where('email', 'joao@empresa-abc.com')->first();
auth()->login($user1);

// Ver informações do usuário logado
echo "Usuário: " . auth()->user()->name . "\n";
echo "Tenant: " . auth()->user()->tenant->name . "\n";
echo "Tenant ID: " . auth()->user()->tenant_id . "\n";

// Buscar usuários do MESMO tenant
$users = \App\Models\User::where('tenant_id', auth()->user()->tenant_id)->get();
echo "\nUsuários do Tenant 1:\n";
foreach ($users as $user) {
    echo "- {$user->name} ({$user->email})\n";
}
```

**✅ Resultado esperado:** Apenas 2 usuários (João e Maria)

---

### **PASSO 4: Testar Login do Tenant 2**

Dentro do tinker:
```php
// Fazer logout primeiro
auth()->logout();

// Login como Pedro (Tenant 2)
$user2 = \App\Models\User::where('email', 'pedro@empresa-xyz.com')->first();
auth()->login($user2);

// Ver informações do usuário logado
echo "Usuário: " . auth()->user()->name . "\n";
echo "Tenant: " . auth()->user()->tenant->name . "\n";
echo "Tenant ID: " . auth()->user()->tenant_id . "\n";

// Buscar usuários do MESMO tenant
$users = \App\Models\User::where('tenant_id', auth()->user()->tenant_id)->get();
echo "\nUsuários do Tenant 2:\n";
foreach ($users as $user) {
    echo "- {$user->name} ({$user->email})\n";
}
```

**✅ Resultado esperado:** Apenas 2 usuários (Pedro e Ana)

---

### **PASSO 5: Testar Relacionamentos**

Dentro do tinker:
```php
// Buscar um tenant
$tenant = \App\Core\Models\Tenant::find(1);

// Ver usuários deste tenant
echo "Tenant: {$tenant->name}\n";
echo "Usuários:\n";
foreach ($tenant->users as $user) {
    echo "- {$user->name} ({$user->email})\n";
}

// Ver assinaturas deste tenant
echo "\nAssinaturas:\n";
foreach ($tenant->subscriptions as $sub) {
    echo "- Plano: {$sub->plan}, Status: {$sub->status}\n";
}
```

**✅ Resultado esperado:** Relacionamentos funcionando

---

### **PASSO 6: Testar Isolamento Automático**

Dentro do tinker:
```php
// Login como usuário do Tenant 1
$user1 = \App\Models\User::where('email', 'joao@empresa-abc.com')->first();
auth()->login($user1);

echo "Logado como: " . auth()->user()->name . " (Tenant ID: " . auth()->user()->tenant_id . ")\n\n";

// Buscar TODOS os usuários (deve retornar apenas do Tenant 1 automaticamente)
$allUsers = \App\Models\User::all();
echo "Usuários visíveis (deve ser apenas do Tenant 1):\n";
foreach ($allUsers as $user) {
    echo "- {$user->name} (Tenant ID: {$user->tenant_id})\n";
}

// Tentar buscar especificamente do Tenant 2 (não deveria ver devido ao Global Scope)
$tenant2Users = \App\Models\User::where('tenant_id', 2)->get();
echo "\nTentando acessar usuários do Tenant 2:\n";
if ($tenant2Users->count() > 0) {
    echo "⚠️ Você conseguiu ver usuários de outro tenant!\n";
    echo "   Isso indica que o isolamento não está funcionando corretamente.\n";
    foreach ($tenant2Users as $user) {
        echo "- {$user->name} (Tenant ID: {$user->tenant_id})\n";
    }
} else {
    echo "✅ Isolamento funcionando! Não conseguiu acessar usuários de outro tenant.\n";
}

// Testar criação automática de tenant_id
echo "\nTestando criação automática de tenant_id:\n";
$newUser = \App\Models\User::create([
    'name' => 'Teste Isolamento',
    'email' => 'teste@empresa-abc.com',
    'username' => 'teste',
    'password' => bcrypt('password123'),
]);
echo "Novo usuário criado com tenant_id: {$newUser->tenant_id}\n";
echo "Tenant ID do usuário logado: " . auth()->user()->tenant_id . "\n";
if ($newUser->tenant_id === auth()->user()->tenant_id) {
    echo "✅ tenant_id foi preenchido automaticamente!\n";
} else {
    echo "⚠️ tenant_id não foi preenchido automaticamente.\n";
}
```

**✅ Isolamento Automático Implementado!**

O isolamento agora funciona automaticamente através de:
- ✅ **SetTenantMiddleware** - Define o tenant atual baseado no usuário autenticado
- ✅ **BelongsToTenant Trait** - Aplica Global Scope automaticamente em models
- ✅ **TenantController** - Controller base com validações de tenant
- ✅ **TenantService** - Serviço centralizado para gerenciar tenant atual

**Como funciona:**
1. Usuário faz login → SetTenantMiddleware define o tenant atual
2. Queries automáticas → Global Scope filtra por tenant_id automaticamente
3. Criação de registros → tenant_id é preenchido automaticamente
4. Validação em controllers → TenantController valida acesso automaticamente

---

## ✅ Checklist de Validação

- [ ] **PASSO 2:** Conseguiu ver 2 tenants e 4 usuários?
- [ ] **PASSO 3:** Ao logar como Tenant 1, conseguiu ver apenas 2 usuários?
- [ ] **PASSO 4:** Ao logar como Tenant 2, conseguiu ver apenas 2 usuários?
- [ ] **PASSO 5:** Os relacionamentos funcionaram?
- [ ] **PASSO 6:** Entendeu como o isolamento funciona?

---

## 🎯 O que Validamos

1. ✅ **Dados criados corretamente** - 2 tenants, 4 usuários, 2 assinaturas
2. ✅ **Relacionamentos funcionando** - Tenant → Users, Tenant → Subscriptions
3. ✅ **Estrutura multitenant pronta** - tenant_id em users, foreign keys corretas
4. ✅ **Base para isolamento** - Pronto para implementar isolamento via middleware/controllers

---

## 📝 Próximos Passos

Agora que o isolamento automático está implementado, os próximos passos são:

1. ✅ **Implementar isolamento automático** via middleware/controllers - **CONCLUÍDO!**
2. ✅ **Criar sistema de autenticação** que respeita o tenant - **CONCLUÍDO!**
3. ✅ **Implementar telas de login/registro** que criam tenant automaticamente - **CONCLUÍDO!**

---

## 📚 Documentação Adicional

Para aprender como usar o isolamento automático, consulte:
- **`COMO_USAR_ISOLAMENTO.md`** - Guia completo de uso do isolamento
- **`GUIA_AUTENTICACAO.md`** - Guia completo de autenticação multitenant
- **`app/Http/Controllers/UserController.php`** - Exemplo de controller com isolamento
- **`app/Http/Controllers/AuthController.php`** - Controller de autenticação completo

---

**Boa sorte com os testes! 🚀**

