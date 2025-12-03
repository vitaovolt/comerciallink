# 🧪 Como Executar Testes Automatizados

Este guia explica como executar e trabalhar com os testes automatizados do sistema ComercialLink.

---

## 🚀 Executando Testes

### Executar Todos os Testes
```bash
php artisan test
```

ou

```bash
vendor/bin/phpunit
```

### Executar Testes Específicos

#### Por Suite (Unit ou Feature)
```bash
php artisan test --testsuite=Unit
php artisan test --testsuite=Feature
```

#### Por Arquivo
```bash
php artisan test tests/Feature/Tenant/TenantIsolationTest.php
```

#### Por Método
```bash
php artisan test --filter test_tenant_nao_ve_clientes_de_outro_tenant
```

### Executar com Cobertura de Código
```bash
php artisan test --coverage
```

### Executar com Relatório HTML
```bash
php artisan test --coverage-html=coverage
```

---

## 📁 Estrutura de Testes

```
tests/
├── TestCase.php                    # Base para todos os testes
├── CreatesApplication.php          # Trait para criar aplicação
├── Traits/
│   └── TenantTestCase.php          # Helpers para testes multitenant
├── Unit/                           # Testes unitários
│   └── Services/
│       └── TenantServiceTest.php
└── Feature/                        # Testes de integração
    ├── Tenant/
    │   └── TenantIsolationTest.php
    └── Clientes/
        └── ClienteControllerTest.php
```

---

## 🛠️ Criando Novos Testes

### Criar Teste Unitário
```bash
php artisan make:test Services/EstoqueServiceTest --unit
```

### Criar Teste de Feature
```bash
php artisan make:test Produtos/ProdutoControllerTest
```

### Criar Factory
```bash
php artisan make:factory FornecedorFactory --model="App\Models\Fornecedor"
```

---

## 📝 Escrevendo Testes

### Exemplo Básico
```php
<?php

namespace Tests\Feature\Clientes;

use Tests\TestCase;
use Tests\Traits\TenantTestCase;

class ClienteControllerTest extends TestCase
{
    use TenantTestCase;

    public function test_usuario_pode_criar_cliente(): void
    {
        // Arrange
        $user = $this->actingAsUser();

        // Act
        $response = $this->post('/clientes', [
            'nome' => 'João Silva',
            'email' => 'joao@teste.com',
        ]);

        // Assert
        $response->assertRedirect();
        $this->assertDatabaseHas('clientes', [
            'nome' => 'João Silva',
        ]);
    }
}
```

### Usando Factories
```php
// Criar tenant
$tenant = $this->createTenant();

// Criar usuário
$user = $this->createUser($tenant);

// Criar cliente
$cliente = Cliente::factory()->create([
    'tenant_id' => $tenant->id,
    'nome' => 'Teste',
]);
```

### Testando Isolamento Multitenant
```php
public function test_tenant_nao_ve_dados_de_outro_tenant(): void
{
    $tenant1 = $this->createTenant();
    $tenant2 = $this->createTenant();

    $cliente1 = Cliente::factory()->create(['tenant_id' => $tenant1->id]);
    $cliente2 = Cliente::factory()->create(['tenant_id' => $tenant2->id]);

    $user1 = $this->actingAsUser(null, $tenant1);

    $clientes = Cliente::all();
    $this->assertCount(1, $clientes);
    $this->assertEquals($cliente1->id, $clientes->first()->id);
}
```

---

## 🔧 Helpers Disponíveis

### TenantTestCase Trait

O trait `TenantTestCase` fornece os seguintes métodos:

#### `createTenant(array $attributes = []): Tenant`
Cria um tenant para testes.

#### `createUser(?Tenant $tenant = null, array $attributes = []): User`
Cria um usuário para testes. Se não fornecer tenant, cria um automaticamente.

#### `actingAsUser(?User $user = null, ?Tenant $tenant = null): User`
Autentica como um usuário e define o tenant atual automaticamente.

#### `setCurrentTenant(Tenant $tenant): void`
Define o tenant atual sem autenticar.

#### `clearCurrentTenant(): void`
Limpa o tenant atual.

---

## ✅ Assertions Úteis

### HTTP Assertions
```php
$response->assertStatus(200);
$response->assertRedirect();
$response->assertSessionHasErrors(['campo']);
$response->assertJson(['key' => 'value']);
```

### Database Assertions
```php
$this->assertDatabaseHas('clientes', ['nome' => 'João']);
$this->assertDatabaseMissing('clientes', ['nome' => 'Maria']);
$this->assertDatabaseCount('clientes', 5);
```

### Model Assertions
```php
$this->assertEquals($expected, $actual);
$this->assertCount(3, $collection);
$this->assertTrue($condition);
$this->assertNull($value);
```

---

## 🐛 Debugging Testes

### Ver SQL Executado
```php
DB::enableQueryLog();
// ... seu código ...
dd(DB::getQueryLog());
```

### Ver Dados no Banco
```php
dd(Cliente::all()->toArray());
```

### Ver Resposta HTTP
```php
$response->dump();
```

---

## 📊 Cobertura de Código

### Meta de Cobertura
- **Inicial**: 60-70%
- **Ideal**: 80%+

### Verificar Cobertura
```bash
php artisan test --coverage
```

### Gerar Relatório HTML
```bash
php artisan test --coverage-html=coverage
# Abrir: coverage/index.html
```

---

## ⚠️ Problemas Comuns

### Erro: "Tenant não definido"
**Solução**: Use `$this->actingAsUser()` ou `$this->setCurrentTenant($tenant)` antes de criar registros.

### Erro: "Factory não encontrada"
**Solução**: Certifique-se de que a factory está em `database/factories/` e o model usa `HasFactory`.

### Erro: "Database não encontrada"
**Solução**: O PHPUnit usa SQLite em memória (`:memory:`) automaticamente. Verifique `phpunit.xml`.

### Testes Lentos
**Solução**: 
- Use `RefreshDatabase` apenas quando necessário
- Evite criar muitos dados desnecessários
- Use factories ao invés de seeders

---

## 🔄 CI/CD

### GitHub Actions (Exemplo)
```yaml
name: Tests

on: [push, pull_request]

jobs:
  test:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v2
      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.2'
      - name: Install Dependencies
        run: composer install
      - name: Run Tests
        run: php artisan test
```

---

## 📚 Recursos

- [Laravel Testing Documentation](https://laravel.com/docs/testing)
- [PHPUnit Documentation](https://phpunit.de/documentation.html)
- [ESTRATEGIA_TESTES_AUTOMATIZADOS.md](./ESTRATEGIA_TESTES_AUTOMATIZADOS.md) - Estratégia completa

---

**Última Atualização**: Dezembro 2025

