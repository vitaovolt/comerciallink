# 🧪 Estratégia de Testes Automatizados - Sistema ComercialLink

## 📋 Visão Geral

Este documento define a estratégia completa de testes automatizados para o sistema ComercialLink, um SaaS multitenant de automação comercial.

---

## 🎯 Objetivos dos Testes

### 1. Garantir Qualidade
- Validar que todas as funcionalidades funcionam corretamente
- Prevenir regressões ao adicionar novas features
- Documentar comportamento esperado do sistema

### 2. Garantir Isolamento Multitenant
- **CRÍTICO**: Validar que dados de um tenant não são acessíveis por outros
- Garantir que queries sempre filtram por `tenant_id`
- Validar que middleware e traits funcionam corretamente

### 3. Validar Regras de Negócio
- Estoque não pode ficar negativo
- Caixa deve estar aberto para operações
- Módulos devem estar ativos para acesso
- Validações de formulários

### 4. Facilitar Refatoração
- Testes servem como documentação viva
- Permitem refatorar com confiança
- Identificam quebras rapidamente

---

## 📊 Pirâmide de Testes

```
        /\
       /E2E\          ← Poucos testes E2E (críticos)
      /------\
     /Integração\     ← Testes de integração (módulos)
    /------------\
   /   Unitários   \  ← Muitos testes unitários (services, models)
  /----------------\
```

### Distribuição Recomendada
- **70%** Testes Unitários (Services, Models, Helpers)
- **20%** Testes de Integração (Controllers, Rotas, Middleware)
- **10%** Testes E2E (Fluxos críticos completos)

---

## 🏗️ Estrutura de Testes

```
tests/
├── TestCase.php                    # Base para todos os testes
├── Traits/
│   ├── TenantTestCase.php          # Helpers para testes multitenant
│   └── DatabaseTransactions.php    # Trait para transações
├── Unit/
│   ├── Services/                   # Testes de services
│   │   ├── TenantServiceTest.php
│   │   ├── EstoqueServiceTest.php
│   │   └── ConfiguracaoServiceTest.php
│   ├── Models/                     # Testes de models
│   │   ├── ProdutoTest.php
│   │   └── ClienteTest.php
│   └── Traits/                     # Testes de traits
│       └── BelongsToTenantTest.php
├── Feature/
│   ├── Tenant/                     # Testes de isolamento
│   │   ├── TenantIsolationTest.php
│   │   └── TenantMiddlewareTest.php
│   ├── Auth/                       # Testes de autenticação
│   │   ├── LoginTest.php
│   │   └── RegisterTest.php
│   ├── Clientes/                   # Testes de módulos
│   │   ├── ClienteControllerTest.php
│   │   └── ClienteRoutesTest.php
│   ├── Produtos/
│   │   ├── ProdutoControllerTest.php
│   │   └── ProdutoVariacaoTest.php
│   ├── Estoque/
│   │   ├── EstoqueControllerTest.php
│   │   └── EstoqueMovimentacaoTest.php
│   └── Configuracoes/
│       └── ConfiguracaoControllerTest.php
└── Helpers/
    └── TestHelpers.php             # Funções auxiliares
```

---

## 🧩 Tipos de Testes

### 1. Testes Unitários

**O que testar:**
- Services (lógica de negócio)
- Models (relacionamentos, scopes, accessors)
- Traits (BelongsToTenant, etc)
- Helpers e utilitários

**Exemplo:**
```php
class EstoqueServiceTest extends TestCase
{
    public function test_registra_movimentacao_entrada()
    {
        // Arrange
        $tenant = $this->createTenant();
        $produto = $this->createProduto($tenant);
        
        // Act
        $movimentacao = EstoqueService::registrarMovimentacao([
            'produto_id' => $produto->id,
            'tipo' => 'entrada',
            'quantidade' => 10,
        ]);
        
        // Assert
        $this->assertEquals(10, $produto->fresh()->estoque_atual);
    }
}
```

### 2. Testes de Integração

**O que testar:**
- Controllers (endpoints completos)
- Rotas (middleware, validações)
- Relacionamentos entre models
- Fluxos de negócio completos

**Exemplo:**
```php
class ClienteControllerTest extends TenantTestCase
{
    public function test_usuario_pode_criar_cliente()
    {
        $user = $this->createUser();
        $this->actingAs($user);
        
        $response = $this->post('/clientes', [
            'nome' => 'João Silva',
            'email' => 'joao@teste.com',
        ]);
        
        $response->assertRedirect();
        $this->assertDatabaseHas('clientes', [
            'nome' => 'João Silva',
            'tenant_id' => $user->tenant_id,
        ]);
    }
}
```

### 3. Testes de Isolamento Multitenant

**O que testar:**
- Dados de um tenant não são visíveis para outro
- Queries sempre filtram por tenant_id
- Middleware bloqueia acesso entre tenants
- Trait BelongsToTenant funciona corretamente

**Exemplo:**
```php
class TenantIsolationTest extends TenantTestCase
{
    public function test_tenant_nao_ve_dados_de_outro_tenant()
    {
        $tenant1 = $this->createTenant();
        $tenant2 = $this->createTenant();
        
        $user1 = $this->createUser($tenant1);
        $user2 = $this->createUser($tenant2);
        
        $cliente1 = $this->createCliente($tenant1);
        $cliente2 = $this->createCliente($tenant2);
        
        // Login como user1
        $this->actingAs($user1);
        
        // Deve ver apenas cliente1
        $clientes = Cliente::all();
        $this->assertCount(1, $clientes);
        $this->assertEquals($cliente1->id, $clientes->first()->id);
        
        // Não deve conseguir acessar cliente2
        $response = $this->get("/clientes/{$cliente2->id}");
        $response->assertStatus(404);
    }
}
```

### 4. Testes E2E (End-to-End)

**O que testar:**
- Fluxos críticos completos
- Integração entre múltiplos módulos
- Fluxos de usuário principais

**Exemplo:**
```php
class VendaCompletaTest extends TenantTestCase
{
    public function test_fluxo_completo_de_venda()
    {
        $user = $this->createUser();
        $this->actingAs($user);
        
        // 1. Criar produto
        $produto = $this->createProduto();
        
        // 2. Adicionar estoque
        $this->post('/estoque', [
            'produto_id' => $produto->id,
            'tipo' => 'entrada',
            'quantidade' => 10,
        ]);
        
        // 3. Criar cliente
        $cliente = $this->createCliente();
        
        // 4. Criar venda
        $response = $this->post('/vendas', [
            'cliente_id' => $cliente->id,
            'itens' => [
                ['produto_id' => $produto->id, 'quantidade' => 2]
            ],
        ]);
        
        // 5. Verificar estoque atualizado
        $this->assertEquals(8, $produto->fresh()->estoque_atual);
    }
}
```

---

## 🔧 Ferramentas e Configuração

### PHPUnit
- Framework principal de testes
- Já configurado no projeto
- Executar: `php artisan test` ou `vendor/bin/phpunit`

### Database
- **Testes**: SQLite em memória (`:memory:`)
- **Isolamento**: Cada teste roda em transação
- **Factories**: Para criar dados de teste facilmente

### Coverage
- Meta: **70% de cobertura** inicialmente
- Focar em: Services, Controllers críticos, Isolamento

---

## 📝 Padrões de Teste

### 1. Nomenclatura
- Classes: `NomeDoTesteTest`
- Métodos: `test_acao_espera_resultado()` ou `testAcaoEsperaResultado()`

### 2. Estrutura AAA (Arrange-Act-Assert)
```php
public function test_exemplo()
{
    // Arrange - Preparar dados
    $tenant = $this->createTenant();
    $user = $this->createUser($tenant);
    
    // Act - Executar ação
    $result = $service->doSomething();
    
    // Assert - Validar resultado
    $this->assertEquals('expected', $result);
}
```

### 3. Isolamento
- Cada teste é independente
- Usar `RefreshDatabase` ou transações
- Limpar dados entre testes

### 4. Dados de Teste
- Usar Factories sempre que possível
- Criar helpers para dados comuns
- Evitar dados hardcoded

---

## 🎯 Prioridades de Testes

### Fase 1: Base (Alta Prioridade) ✅
1. **Isolamento Multitenant** - CRÍTICO
   - Testes de isolamento de dados
   - Testes de middleware
   - Testes de trait BelongsToTenant

2. **Autenticação**
   - Login/Logout
   - Registro de tenant
   - Recuperação de senha

3. **Core Services**
   - TenantService
   - ConfiguracaoService

### Fase 2: Módulos Implementados (Média Prioridade)
4. **Clientes**
   - CRUD completo
   - Validações
   - Isolamento

5. **Produtos**
   - CRUD completo
   - Variações
   - Categorias

6. **Estoque**
   - Movimentações
   - Reservas
   - Validações de estoque

7. **Fornecedores**
   - CRUD completo
   - Validações

8. **Configurações**
   - Ativação/desativação de módulos
   - Configurações por tenant

### Fase 3: Módulos Futuros (Baixa Prioridade)
9. **PDV** (quando implementado)
10. **Caixa** (quando implementado)
11. **Pedidos** (quando implementado)

---

## 🚀 Como Começar

### 1. Configurar Ambiente
```bash
# Já está configurado no phpunit.xml
# SQLite em memória para testes rápidos
```

### 2. Criar Factories
```bash
php artisan make:factory TenantFactory
php artisan make:factory UserFactory
php artisan make:factory ClienteFactory
php artisan make:factory ProdutoFactory
```

### 3. Criar Testes Base
- `TenantTestCase` - Base para testes multitenant
- Helpers comuns

### 4. Começar pelos Críticos
1. Testes de isolamento multitenant
2. Testes de autenticação
3. Testes dos services principais

---

## 📊 Métricas de Sucesso

### Cobertura de Código
- **Meta inicial**: 60-70%
- **Meta ideal**: 80%+
- **Foco**: Services, Controllers, Isolamento

### Testes por Módulo
- **Mínimo**: 5-10 testes por módulo
- **Ideal**: 15-20 testes por módulo
- **Críticos**: Isolamento sempre testado

### Tempo de Execução
- **Meta**: Todos os testes em < 2 minutos
- **Unitários**: < 30 segundos
- **Integração**: < 1 minuto
- **E2E**: < 30 segundos

---

## 🔄 CI/CD

### Integração Contínua
- Executar testes em cada commit
- Bloquear merge se testes falharem
- Gerar relatório de cobertura

### Pipeline Sugerido
```yaml
1. Instalar dependências
2. Executar testes unitários
3. Executar testes de integração
4. Gerar relatório de cobertura
5. Executar testes E2E (opcional)
```

---

## 📚 Boas Práticas

### ✅ Fazer
- Testar casos de sucesso E falha
- Testar validações
- Testar isolamento multitenant sempre
- Usar factories para dados
- Manter testes rápidos
- Testar regras de negócio

### ❌ Evitar
- Testes que dependem de outros testes
- Dados hardcoded
- Testes muito lentos
- Testar implementação interna (testar comportamento)
- Ignorar isolamento multitenant

---

## 🎓 Exemplos Práticos

### Exemplo 1: Teste de Service
```php
class EstoqueServiceTest extends TenantTestCase
{
    public function test_nao_permitir_estoque_negativo()
    {
        $produto = $this->createProduto(['estoque_atual' => 5]);
        
        $this->expectException(EstoqueInsuficienteException::class);
        
        EstoqueService::registrarMovimentacao([
            'produto_id' => $produto->id,
            'tipo' => 'saida',
            'quantidade' => 10, // Mais que o disponível
        ]);
    }
}
```

### Exemplo 2: Teste de Controller
```php
class ClienteControllerTest extends TenantTestCase
{
    public function test_validacao_de_email_duplicado()
    {
        $user = $this->createUser();
        $this->actingAs($user);
        
        $this->createCliente(['email' => 'teste@teste.com']);
        
        $response = $this->post('/clientes', [
            'nome' => 'Outro Cliente',
            'email' => 'teste@teste.com', // Duplicado
        ]);
        
        $response->assertSessionHasErrors('email');
    }
}
```

### Exemplo 3: Teste de Isolamento
```php
class TenantIsolationTest extends TenantTestCase
{
    public function test_produtos_isolados_por_tenant()
    {
        $tenant1 = $this->createTenant();
        $tenant2 = $this->createTenant();
        
        $produto1 = $this->createProduto($tenant1);
        $produto2 = $this->createProduto($tenant2);
        
        $user1 = $this->createUser($tenant1);
        $this->actingAs($user1);
        
        $produtos = Produto::all();
        $this->assertCount(1, $produtos);
        $this->assertEquals($produto1->id, $produtos->first()->id);
    }
}
```

---

## 📖 Referências

- [Laravel Testing Documentation](https://laravel.com/docs/testing)
- [PHPUnit Documentation](https://phpunit.de/documentation.html)
- [Testing Best Practices](https://github.com/goldbergyoni/javascript-testing-best-practices)

---

## ✅ Checklist de Implementação

### Estrutura Base
- [ ] TestCase melhorado com helpers
- [ ] TenantTestCase criado
- [ ] Factories criadas (Tenant, User, Cliente, Produto)
- [ ] Helpers de teste criados

### Testes Críticos
- [ ] Testes de isolamento multitenant
- [ ] Testes de autenticação
- [ ] Testes de TenantService
- [ ] Testes de BelongsToTenant trait

### Testes de Módulos
- [ ] Clientes (CRUD + isolamento)
- [ ] Produtos (CRUD + variações + isolamento)
- [ ] Estoque (movimentações + isolamento)
- [ ] Fornecedores (CRUD + isolamento)
- [ ] Configurações (módulos + isolamento)

### CI/CD
- [ ] Pipeline configurado
- [ ] Relatório de cobertura
- [ ] Testes executam automaticamente

---

**Criado em**: Dezembro 2025  
**Versão**: 1.0.0  
**Status**: Em implementação

