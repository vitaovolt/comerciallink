# 🔒 Como Usar o Isolamento Automático de Tenant

Este documento explica como usar o sistema de isolamento automático implementado.

---

## 📋 Componentes Implementados

### 1. **TenantService** (`app/Core/Services/TenantService.php`)
Serviço centralizado para gerenciar o tenant atual da requisição.

**Métodos principais:**
- `getCurrentTenant()` - Obtém o tenant atual
- `getCurrentTenantId()` - Obtém o ID do tenant atual
- `setCurrentTenant($tenant)` - Define o tenant atual
- `hasCurrentTenant()` - Verifica se há tenant atual
- `isCurrentTenant($tenant)` - Verifica se é o tenant atual

### 2. **SetTenantMiddleware** (`app/Core/Middleware/SetTenantMiddleware.php`)
Middleware que define automaticamente o tenant atual baseado no usuário autenticado.

**Já registrado em:** `bootstrap/app.php`

### 3. **BelongsToTenant Trait** (`app/Core/Traits/BelongsToTenant.php`)
Trait que aplica isolamento automático em models.

**Funcionalidades:**
- Global Scope que filtra automaticamente por `tenant_id`
- Auto-preenchimento de `tenant_id` ao criar registros
- Métodos auxiliares para trabalhar com tenant

### 4. **TenantController** (`app/Http/Controllers/TenantController.php`)
Controller base com métodos auxiliares para validação de tenant.

**Métodos disponíveis:**
- `getCurrentTenant()` - Obtém o tenant atual
- `getCurrentTenantId()` - Obtém o ID do tenant atual
- `ensureTenantAccess($tenantId)` - Valida acesso ao tenant
- `ensureModelBelongsToTenant($model)` - Valida se modelo pertence ao tenant
- `applyTenantScope($query)` - Aplica filtro de tenant em query

### 5. **EnsureTenantIsolation Middleware** (`app/Core/Middleware/EnsureTenantIsolation.php`)
Middleware opcional para validação adicional de isolamento em rotas específicas.

---

## 🚀 Como Usar

### **1. Aplicar Isolamento em um Model**

Para que um model tenha isolamento automático, adicione o trait `BelongsToTenant`:

```php
<?php

namespace App\Models;

use App\Core\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'name',
        'price',
        // ...
    ];
}
```

**O que isso faz:**
- ✅ Todas as queries (`Product::all()`, `Product::find()`, etc.) retornam apenas produtos do tenant atual
- ✅ Ao criar um produto, o `tenant_id` é preenchido automaticamente
- ✅ Não é possível acessar produtos de outros tenants

**Exemplo:**
```php
// Retorna apenas produtos do tenant atual
$products = Product::all();

// Criar produto - tenant_id é preenchido automaticamente
$product = Product::create([
    'name' => 'Produto Teste',
    'price' => 100.00,
    // tenant_id é preenchido automaticamente!
]);

// Se precisar buscar sem filtro (cuidado!):
$allProducts = Product::withoutTenantScope()->get();
```

---

### **2. Criar um Controller com Isolamento**

Estenda `TenantController` ao invés de `Controller`:

```php
<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends TenantController
{
    public function index()
    {
        // Automaticamente retorna apenas produtos do tenant atual
        $products = Product::all();
        
        return view('products.index', compact('products'));
    }

    public function show(Product $product)
    {
        // Valida se o produto pertence ao tenant atual
        // Se não pertencer, retorna 403 automaticamente
        $this->ensureModelBelongsToTenant($product);
        
        return view('products.show', compact('product'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
        ]);

        // tenant_id é preenchido automaticamente pelo trait
        $product = Product::create($validated);
        
        return redirect()->route('products.show', $product);
    }
}
```

---

### **3. Usar TenantService Diretamente**

Se precisar acessar o tenant atual em qualquer lugar do código:

```php
use App\Core\Services\TenantService;

// Obter tenant atual
$tenant = TenantService::getCurrentTenant();
$tenantId = TenantService::getCurrentTenantId();

// Verificar se há tenant
if (TenantService::hasCurrentTenant()) {
    // Fazer algo
}

// Verificar se um ID pertence ao tenant atual
if (TenantService::isCurrentTenant($someTenantId)) {
    // É o tenant atual
}
```

---

### **4. Aplicar Middleware de Isolamento em Rotas Específicas**

Para rotas que precisam de validação adicional:

```php
// routes/web.php
use App\Core\Middleware\EnsureTenantIsolation;

Route::middleware([EnsureTenantIsolation::class])->group(function () {
    Route::get('/tenants/{tenant}/users', [UserController::class, 'index']);
});
```

---

## ✅ Exemplo Completo: Controller de Usuários

Veja o arquivo `app/Http/Controllers/UserController.php` para um exemplo completo de como usar o isolamento.

**Características:**
- ✅ Estende `TenantController`
- ✅ Usa `ensureModelBelongsToTenant()` para validar acesso
- ✅ O model `User` usa o trait `BelongsToTenant` (ou deveria usar)
- ✅ Isolamento automático em todas as operações

---

## 🔍 Como Funciona Internamente

### Fluxo de Isolamento:

1. **Usuário faz login** → `auth()->user()` tem `tenant_id`

2. **SetTenantMiddleware executa** → Define o tenant atual no `TenantService`

3. **Query é executada** → O Global Scope do trait `BelongsToTenant` adiciona `WHERE tenant_id = ?`

4. **Resultado** → Apenas dados do tenant atual são retornados

### Exemplo de Query Gerada:

```php
// Código:
Product::where('price', '>', 100)->get();

// SQL gerado (com isolamento):
SELECT * FROM products 
WHERE tenant_id = 1 
AND price > 100;
```

---

## ⚠️ Pontos de Atenção

### 1. **Models que NÃO devem ter isolamento:**
- `Tenant` (model de tenant)
- Models administrativos globais (se houver)

### 2. **Quando usar `withoutTenantScope()`:**
- Apenas em operações administrativas
- Com muito cuidado e validação adicional
- Preferencialmente em comandos Artisan ou jobs

### 3. **Validação em Controllers:**
- Sempre use `ensureModelBelongsToTenant()` ao acessar recursos específicos
- Isso garante que mesmo se o Global Scope falhar, o acesso será negado

---

## 🧪 Testando o Isolamento

### Teste 1: Verificar que queries são filtradas

```php
// No tinker, após login:
$user = auth()->user();
echo "Tenant ID: " . $user->tenant_id . "\n";

// Buscar produtos - deve retornar apenas do tenant atual
$products = Product::all();
echo "Produtos encontrados: " . $products->count() . "\n";
```

### Teste 2: Tentar acessar recurso de outro tenant

```php
// Login como Tenant 1
auth()->login($user1);

// Tentar buscar produto do Tenant 2 (não deve funcionar)
$product = Product::find($productIdFromTenant2);
// Deve retornar null ou erro
```

### Teste 3: Criar recurso (tenant_id automático)

```php
// Login como Tenant 1
auth()->login($user1);

// Criar produto
$product = Product::create(['name' => 'Teste', 'price' => 100]);

// Verificar que tenant_id foi preenchido
echo "Tenant ID do produto: " . $product->tenant_id . "\n";
// Deve ser igual ao tenant_id do usuário logado
```

---

## 📝 Próximos Passos

Agora que o isolamento está implementado, você pode:

1. ✅ Aplicar o trait `BelongsToTenant` em todos os models que precisam de isolamento
2. ✅ Criar controllers que estendem `TenantController`
3. ✅ Testar o isolamento com dados reais
4. ✅ Implementar autenticação que respeita o tenant

---

**Boa sorte! 🚀**

