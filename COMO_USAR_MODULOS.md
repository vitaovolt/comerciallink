# 📦 Como Usar o Sistema de Módulos

Este documento explica como usar o sistema de módulos implementado.

---

## 📋 Componentes Implementados

### 1. **Models**
- `Module` - Módulos disponíveis no sistema
- `TenantModule` - Relação entre tenant e módulos (com controle de ativação e expiração)

### 2. **Middleware**
- `CheckModuleAccess` - Verifica se o tenant tem acesso ao módulo antes de permitir acesso à rota

### 3. **Seeder**
- `ModuleSeeder` - Cria os módulos básicos do sistema

---

## 🚀 Como Usar

### 1. Verificar se Tenant tem Módulo

```php
use App\Core\Services\TenantService;

$tenant = TenantService::getCurrentTenant();

// Verificar se tem acesso a um módulo específico
if ($tenant->hasModule('caixa')) {
    // Tenant tem acesso ao módulo Caixa
}

// Obter todos os módulos ativos do tenant
$activeModules = $tenant->activeModules()->get();
```

### 2. Usar Middleware em Rotas

```php
// routes/web.php
use App\Core\Middleware\CheckModuleAccess;

// Proteger uma rota específica
Route::middleware(['auth', CheckModuleAccess::class . ':caixa'])->group(function () {
    Route::get('/caixa', [CaixaController::class, 'index'])->name('caixa.index');
    Route::get('/caixa/abrir', [CaixaController::class, 'abrir'])->name('caixa.abrir');
});

// Proteger um grupo de rotas
Route::prefix('estoque')
    ->middleware(['auth', CheckModuleAccess::class . ':estoque'])
    ->group(function () {
        Route::get('/', [EstoqueController::class, 'index'])->name('estoque.index');
        Route::post('/', [EstoqueController::class, 'store'])->name('estoque.store');
    });
```

### 3. Ativar Módulo para um Tenant

```php
use App\Core\Models\Module;
use App\Core\Models\Tenant;
use App\Core\Models\TenantModule;

$tenant = Tenant::find(1);
$module = Module::where('slug', 'caixa')->first();

// Ativar módulo permanentemente
$tenant->modules()->attach($module->id, [
    'active' => true,
    'expires_at' => null,
]);

// Ativar módulo com expiração (30 dias)
$tenant->modules()->attach($module->id, [
    'active' => true,
    'expires_at' => now()->addDays(30),
]);
```

### 4. Desativar Módulo para um Tenant

```php
// Desativar módulo (mantém registro, apenas desativa)
$tenantModule = TenantModule::where('tenant_id', $tenant->id)
    ->where('module_id', $module->id)
    ->first();

$tenantModule->update(['active' => false]);

// Ou remover completamente
$tenant->modules()->detach($module->id);
```

### 5. Verificar Módulos Ativos no Controller

```php
use App\Core\Services\TenantService;
use App\Http\Controllers\TenantController;

class CaixaController extends TenantController
{
    public function index()
    {
        $tenant = $this->getCurrentTenant();
        
        // Verificar acesso (middleware já fez isso, mas pode verificar novamente)
        if (!$tenant->hasModule('caixa')) {
            abort(403, 'Você não tem acesso ao módulo Caixa.');
        }
        
        // Sua lógica aqui
    }
}
```

---

## 📝 Módulos Disponíveis

Os seguintes módulos foram criados pelo seeder:

1. **Dashboard** (`dashboard`) - Painel principal
2. **Cadastros** (`cadastros`) - Cadastros básicos
3. **Caixa** (`caixa`) - Controle de caixa
4. **Estoque** (`estoque`) - Controle de estoque
5. **Pedidos** (`pedidos`) - Gestão de pedidos
6. **PDV** (`pdv`) - Ponto de venda
7. **Fiscal** (`fiscal`) - Documentos fiscais
8. **Relatórios** (`relatorios`) - Relatórios gerenciais

---

## 🔍 Exemplos Práticos

### Exemplo 1: Menu Dinâmico Baseado em Módulos

```php
// No controller ou service
$tenant = TenantService::getCurrentTenant();
$modules = $tenant->activeModules()->get();

// No frontend (Vue)
// Passar módulos para o componente de menu
```

### Exemplo 2: Ativar Módulos no Registro

```php
// No AuthController::register()
$tenant = Tenant::create([...]);

// Ativar módulos básicos para novo tenant
$basicModules = Module::whereIn('slug', ['dashboard', 'cadastros'])->get();
foreach ($basicModules as $module) {
    $tenant->modules()->attach($module->id, [
        'active' => true,
        'expires_at' => null, // Permanente
    ]);
}
```

### Exemplo 3: Verificar Acesso em Blade/Vue

```php
// No controller, passar módulos ativos
$tenant = TenantService::getCurrentTenant();
$hasCaixa = $tenant->hasModule('caixa');
$hasEstoque = $tenant->hasModule('estoque');

return Inertia::render('Dashboard', [
    'modules' => [
        'caixa' => $hasCaixa,
        'estoque' => $hasEstoque,
    ],
]);
```

---

## ⚠️ Pontos de Atenção

1. **Middleware deve ser usado após 'auth'**: O middleware `CheckModuleAccess` precisa que o tenant esteja definido, então deve vir após o middleware de autenticação.

2. **Verificação de Expiração**: O sistema verifica automaticamente se o módulo expirou. Módulos com `expires_at = null` são permanentes.

3. **Isolamento de Tenant**: O model `TenantModule` usa o trait `BelongsToTenant`, então já está isolado por tenant automaticamente.

---

## 🧪 Testando

```php
// No tinker
php artisan tinker

// Verificar módulos criados
\App\Core\Models\Module::all();

// Criar tenant e ativar módulo
$tenant = \App\Core\Models\Tenant::first();
$module = \App\Core\Models\Module::where('slug', 'caixa')->first();
$tenant->modules()->attach($module->id, ['active' => true]);

// Verificar se tem acesso
$tenant->hasModule('caixa'); // true
```

---

**Boa sorte! 🚀**

