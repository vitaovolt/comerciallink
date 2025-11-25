# 🚀 Plano de Ação - Sistema SaaS de Automação Comercial

**Versão**: 1.0.0  
**Data**: Janeiro 2025  
**Objetivo**: Plano estruturado para desenvolvimento incremental do SaaS

---

## 📋 Visão Geral do Projeto

### Objetivo
Desenvolver um sistema SaaS de automação comercial para pequenos e médios negócios, com:
- ✅ Sistema modularizado (Core + Módulos separados)
- ✅ Modelo de assinatura recorrente (Asaas)
- ✅ Período de teste gratuito
- ✅ Flexibilidade para mudar planos e liberação de módulos
- ✅ Desenvolvimento incremental (tela por tela)

### Stack Tecnológica
- **Backend**: Laravel 12 + PHP 8.2+ + PostgreSQL
- **Frontend**: Vue.js 3 + Inertia.js + Tailwind CSS
- **Pagamentos**: Asaas API
- **Fiscal**: FocusNFe / InvoiCy

---

## 🎯 Arquitetura de Módulos

### Módulo Core (Versão Base)
1. **Autenticação & Usuários**
   - Login/Logout
   - Cadastro de usuários
   - Perfis de usuário
   - Gerenciamento de permissões

2. **Gestão de Tenants**
   - Cadastro de estabelecimento
   - Configurações básicas
   - Plano/Assinatura
   - Trial/Período de teste

3. **Dashboard**
   - Visão geral
   - Métricas básicas
   - Notificações

### Módulos Adicionais (Separados)
1. **Módulo Caixa**
   - Abertura/Fechamento
   - Movimentações
   - Relatórios financeiros

2. **Módulo Estoque**
   - Controle de produtos
   - Movimentações
   - Alertas de estoque mínimo
   - Categorias

3. **Módulo Pedidos**
   - Criação de pedidos
   - Gestão de status
   - Histórico
   - Delivery/Balcão

4. **Módulo PDV**
   - Vendas diretas
   - Scanner de código de barras
   - Formas de pagamento
   - Comprovantes

5. **Módulo Cadastros**
   - Clientes
   - Fornecedores
   - Entregadores
   - Produtos

6. **Módulo Fiscal**
   - Emissão NFe/NFCe
   - Integração FocusNFe
   - Relatórios fiscais

7. **Módulo Relatórios**
   - Relatórios de vendas
   - Relatórios financeiros
   - Relatórios de estoque
   - Exportação

8. **Módulo Pagamentos** (Futuro)
   - Gateway de pagamento
   - Conciliação
   - Relatórios

---

## 📊 Estrutura de Planos

### Plano Básico (Core)
- Dashboard
- Cadastros básicos (Cliente, Produto)
- Gestão de usuários

### Planos Avançados
- Adicionar módulos conforme necessidade
- Preço por módulo ou pacotes
- Flexibilidade total na configuração

---

## 🏗️ Fase 1: Fundação (SEMANA 1-2)

### 1.1. Setup do Projeto Laravel
- [ ] Inicializar projeto Laravel 12
- [ ] Configurar PostgreSQL
- [ ] Configurar Inertia.js + Vue.js 3
- [ ] Configurar Tailwind CSS
- [ ] Configurar Vite
- [ ] Estrutura de pastas modular

### 1.2. Sistema Multitenant Base
- [ ] Criar migração `tenants`
- [ ] Criar Model `Tenant`
- [ ] Criar middleware `SetTenantMiddleware`
- [ ] Criar Global Scope para isolamento
- [ ] Testar isolamento de dados

### 1.3. Estrutura de Módulos
- [ ] Criar estrutura de pastas por módulo
- [ ] Criar sistema de detecção de módulos
- [ ] Criar Service Provider para módulos
- [ ] Sistema de rotas por módulo

### 1.4. Tabelas Base Multitenant
- [ ] Migração `users` (com tenant_id)
- [ ] Migração `permissions` (sistema de permissões)
- [ ] Migração `modules` (módulos do sistema)
- [ ] Migração `tenant_modules` (módulos por tenant)
- [ ] Migração `subscriptions` (assinaturas Asaas)
- [ ] Migração `trials` (períodos de teste)

---

## 🔐 Fase 2: Autenticação & Core (SEMANA 3)

### 2.1. Sistema de Autenticação
- [ ] Tela de Login
- [ ] Tela de Cadastro/Registro
- [ ] Tela de Recuperação de Senha
- [ ] Middleware de autenticação
- [ ] Sistema de sessões por tenant

### 2.2. Cadastro de Tenant (Registro)
- [ ] Tela de cadastro de estabelecimento
- [ ] Validação de dados
- [ ] Criação automática de tenant
- [ ] Configuração inicial
- [ ] Ativação de trial automático

### 2.3. Dashboard Básico
- [ ] Layout principal (sidebar, header, footer)
- [ ] Componentes reutilizáveis (DataTable, Modal, etc)
- [ ] Tela de Dashboard vazia
- [ ] Menu de navegação dinâmico (baseado em módulos ativos)

### 2.4. Sistema de Permissões Base
- [ ] Roles e Permissions
- [ ] Middleware de permissão
- [ ] Gate/Policy base
- [ ] Interface de gerenciamento (futuro)

---

## 💳 Fase 3: Integração Asaas (SEMANA 4)

### 3.1. Setup Asaas
- [ ] Instalar SDK/Cliente Asaas
- [ ] Configurar variáveis de ambiente
- [ ] Service para comunicação com Asaas

### 3.2. Gestão de Assinaturas
- [ ] Criar assinatura no Asaas
- [ ] Webhook de atualização de assinatura
- [ ] Verificação de status de assinatura
- [ ] Middleware para verificar assinatura ativa

### 3.3. Sistema de Trial
- [ ] Lógica de trial (X dias gratuitos)
- [ ] Verificação de expiração
- [ ] Notificações de expiração
- [ ] Bloqueio após expiração

### 3.4. Planos e Módulos
- [ ] Tabela de planos
- [ ] Tabela de módulos
- [ ] Relação plano → módulos
- [ ] Verificação de acesso a módulos

---

## 📦 Fase 4: Módulo Core - Cadastros Básicos (SEMANA 5-6)

### 4.1. Módulo de Clientes
- [ ] Migração `clientes` (com tenant_id)
- [ ] Model Cliente
- [ ] Controller ClienteController
- [ ] Service ClienteService
- [ ] Tela de Listagem (DataTable paginada, busca)
- [ ] Tela de Criação/Edição (formulário)
- [ ] Tela de Visualização
- [ ] Validações
- [ ] Soft deletes

### 4.2. Módulo de Produtos
- [ ] Migração `produtos` (com tenant_id)
- [ ] Migração `categorias` (com tenant_id)
- [ ] Models (Produto, Categoria)
- [ ] Controllers e Services
- [ ] Tela de Listagem (DataTable com filtros)
- [ ] Tela de Criação/Edição
- [ ] Upload de imagens (futuro)
- [ ] Código de barras

### 4.3. Componentes Reutilizáveis
- [ ] DataTable component (paginado, busca, ordenação)
- [ ] Modal component
- [ ] Form inputs (reutilizáveis)
- [ ] Dropdown de busca (searchable)
- [ ] Toast notifications
- [ ] Loading states

---

## 💰 Fase 5: Módulo Caixa (SEMANA 7-8)

### 5.1. Estrutura Base
- [ ] Migração `caixas` (com tenant_id)
- [ ] Migração `movimentacoes_caixa` (com tenant_id)
- [ ] Models (Caixa, MovimentacaoCaixa)
- [ ] Services (CaixaService)

### 5.2. Funcionalidades
- [ ] Tela de abertura de caixa
- [ ] Tela de fechamento de caixa
- [ ] Tela de movimentações (entrada/saída)
- [ ] Tela de sangria
- [ ] Tela de suprimento
- [ ] Dashboard do caixa
- [ ] Relatório de caixa

### 5.3. Regras de Negócio
- [ ] Apenas um caixa aberto por vez
- [ ] Validações de valores
- [ ] Histórico completo
- [ ] Integração com módulo de vendas (futuro)

---

## 📊 Fase 6: Módulo Estoque (SEMANA 9-10)

### 6.1. Estrutura Base
- [ ] Migração `estoques` (com tenant_id)
- [ ] Migração `movimentacoes_estoque` (com tenant_id)
- [ ] Migração `reservas` (com tenant_id)
- [ ] Models (Estoque, MovimentacaoEstoque, Reserva)
- [ ] Services (EstoqueService)

### 6.2. Funcionalidades
- [ ] Tela de controle de estoque
- [ ] Tela de entrada de estoque
- [ ] Tela de saída de estoque
- [ ] Tela de ajuste manual
- [ ] Tela de reservas
- [ ] Alertas de estoque mínimo
- [ ] Histórico de movimentações

### 6.3. Regras de Negócio
- [ ] Controle físico vs disponível vs reservado
- [ ] Validações de estoque negativo
- [ ] Sistema de reservas
- [ ] Alertas automáticos

---

## 🛒 Fase 7: Módulo Pedidos (SEMANA 11-12)

### 7.1. Estrutura Base
- [ ] Migração `pedidos` (com tenant_id)
- [ ] Migração `item_pedidos` (com tenant_id)
- [ ] Models (Pedido, ItemPedido)
- [ ] Services (PedidoService)

### 7.2. Funcionalidades
- [ ] Tela de listagem de pedidos
- [ ] Tela de criação de pedido
- [ ] Tela de detalhes do pedido
- [ ] Gestão de status
- [ ] Histórico de alterações
- [ ] Integração com estoque

### 7.3. Regras de Negócio
- [ ] Fluxo de status
- [ ] Validação de estoque
- [ ] Cálculo de totais
- [ ] Tipos: balcão/delivery

---

## 🖥️ Fase 8: Módulo PDV (SEMANA 13-14)

### 8.1. Estrutura Base
- [ ] Integração com módulo de vendas
- [ ] Services (VendaService, PDVService)

### 8.2. Funcionalidades
- [ ] Tela de PDV (interface touch-friendly)
- [ ] Scanner de código de barras
- [ ] Carrinho de compras
- [ ] Formas de pagamento
- [ ] Cálculo de troco
- [ ] Impressão de comprovante
- [ ] Integração com caixa

### 8.3. Regras de Negócio
- [ ] Validação de estoque em tempo real
- [ ] Cálculos automáticos
- [ ] Integração com fiscal (futuro)

---

## 📄 Fase 9: Módulo Fiscal (SEMANA 15-16)

### 9.1. Integração FocusNFe
- [ ] Service FocusNFeService (multitenant)
- [ ] Configuração por tenant
- [ ] Emissão NFCe
- [ ] Emissão NFe
- [ ] Consulta de status
- [ ] Cancelamento

### 9.2. Funcionalidades
- [ ] Tela de documentos fiscais
- [ ] Emissão manual
- [ ] Emissão automática (webhook)
- [ ] Download de XML
- [ ] Relatórios fiscais

---

## 📈 Fase 10: Módulo Relatórios (SEMANA 17)

### 10.1. Relatórios Básicos
- [ ] Relatório de vendas
- [ ] Relatório financeiro
- [ ] Relatório de estoque
- [ ] Relatório de clientes
- [ ] Filtros e exportação

### 10.2. Dashboard Avançado
- [ ] Gráficos de vendas
- [ ] Métricas principais
- [ ] Comparativos
- [ ] KPI's

---

## 🎨 Fase 11: Melhorias e Polimento (SEMANA 18-20)

### 11.1. UX/UI
- [ ] Revisão de todas as telas
- [ ] Componentes padronizados
- [ ] Responsividade completa
- [ ] Animações e transições
- [ ] Feedback visual melhorado

### 11.2. Performance
- [ ] Otimização de queries
- [ ] Cache estratégico
- [ ] Lazy loading
- [ ] Paginação eficiente

### 11.3. Testes
- [ ] Testes unitários (Services)
- [ ] Testes de integração (Controllers)
- [ ] Testes de isolamento multitenant
- [ ] Testes E2E (críticos)

### 11.4. Documentação
- [ ] Documentação de API
- [ ] Guia do usuário
- [ ] Documentação técnica
- [ ] Video tutoriais (futuro)

---

## 🔄 Desenvolvimento Incremental (Metodologia)

### Abordagem: Tela por Tela

Para cada tela/módulo:

1. **Backend First**
   - Migração de banco
   - Model com relacionamentos
   - Service com lógica de negócio
   - Controller com endpoints
   - Validações e regras

2. **Frontend Second**
   - Componente de página (Inertia)
   - Componentes reutilizáveis
   - Formulários
   - DataTables
   - Validações client-side

3. **Integração**
   - Testar fluxo completo
   - Ajustar UX
   - Otimizar queries
   - Adicionar feedback visual

4. **Teste**
   - Testar isolamento multitenant
   - Testar permissões
   - Testar fluxos de negócio
   - Corrigir bugs

### Checklist por Tela

- [ ] Migração criada e testada
- [ ] Model criado com relacionamentos
- [ ] Service criado com regras de negócio
- [ ] Controller criado
- [ ] Rotas configuradas
- [ ] Validações backend
- [ ] Tela Vue criada
- [ ] Componentes reutilizáveis
- [ ] Validações frontend
- [ ] Feedback visual (loading, errors, success)
- [ ] Testado isolamento multitenant
- [ ] Testado permissões
- [ ] Responsivo
- [ ] Documentado (se necessário)

---

## 📁 Estrutura de Pastas Sugerida

```
saas_automacaocomercial/
├── app/
│   ├── Core/
│   │   ├── Models/
│   │   │   ├── Tenant.php
│   │   │   ├── User.php
│   │   │   └── Subscription.php
│   │   ├── Services/
│   │   ├── Middleware/
│   │   │   └── SetTenantMiddleware.php
│   │   └── Traits/
│   │       └── BelongsToTenant.php
│   │
│   ├── Modules/
│   │   ├── Caixa/
│   │   │   ├── Models/
│   │   │   ├── Controllers/
│   │   │   ├── Services/
│   │   │   └── Requests/
│   │   │
│   │   ├── Estoque/
│   │   ├── Pedidos/
│   │   ├── PDV/
│   │   ├── Fiscal/
│   │   ├── Relatorios/
│   │   └── Cadastros/
│   │
│   ├── Services/
│   │   ├── Asaas/
│   │   └── FocusNFe/
│   │
│   └── Http/
│       ├── Controllers/
│       └── Middleware/
│
├── database/
│   ├── migrations/
│   │   ├── core/
│   │   │   ├── 2025_01_create_tenants_table.php
│   │   │   ├── 2025_01_create_users_table.php
│   │   │   └── 2025_01_create_subscriptions_table.php
│   │   └── modules/
│   │       ├── caixa/
│   │       ├── estoque/
│   │       └── pedidos/
│   │
│   └── seeders/
│
├── resources/
│   └── js/
│       ├── Core/
│       │   ├── Components/
│       │   ├── Layouts/
│       │   └── Pages/
│       │       ├── Auth/
│       │       └── Dashboard/
│       │
│       ├── Modules/
│       │   ├── Caixa/
│       │   │   └── Pages/
│       │   ├── Estoque/
│       │   ├── Pedidos/
│       │   └── PDV/
│       │
│       └── Shared/
│           ├── Components/
│           │   ├── DataTable.vue
│           │   ├── Modal.vue
│           │   └── SearchableDropdown.vue
│           └── Composables/
│
└── routes/
    ├── web.php
    ├── core.php
    └── modules/
        ├── caixa.php
        ├── estoque.php
        └── pedidos.php
```

---

## 🔒 Sistema de Módulos e Permissões

### Tabelas Necessárias

```sql
-- Módulos disponíveis no sistema
modules
  - id
  - name (unique)
  - slug (unique)
  - description
  - icon
  - order
  - active

-- Módulos ativos por tenant
tenant_modules
  - id
  - tenant_id
  - module_id
  - active
  - expires_at (null = permanente)
  - created_at

-- Permissões por módulo
permissions
  - id
  - module_id
  - name
  - slug
  - description

-- Permissões por role
role_permissions
  - role_id
  - permission_id

-- Roles por usuário
user_roles
  - user_id
  - role_id
```

### Lógica de Verificação

1. **Middleware de Módulo**
   - Verifica se tenant tem módulo ativo
   - Verifica se não expirou
   - Redireciona se não tiver acesso

2. **Gate/Policy**
   - Verifica permissões específicas
   - Usado em controllers e views

3. **Menu Dinâmico**
   - Carrega apenas módulos ativos
   - Filtra por permissões do usuário

---

## 💳 Integração Asaas

### Funcionalidades Necessárias

1. **Criar Assinatura**
   - Quando tenant completa cadastro
   - Define plano e módulos
   - Cria assinatura no Asaas
   - Ativa trial

2. **Webhooks**
   - `payment.created` - Pagamento recebido
   - `payment.confirmed` - Pagamento confirmado
   - `payment.refused` - Pagamento recusado
   - `subscription.deleted` - Assinatura cancelada

3. **Verificações**
   - Middleware para verificar assinatura ativa
   - Verificar módulos incluídos no plano
   - Bloquear acesso se não pagou

4. **Trial**
   - X dias de acesso gratuito
   - Notificação antes de expirar
   - Bloqueio automático após expiração

---

## ✅ Próximos Passos Imediatos

### 1. Setup Inicial (Esta Semana)
- [ ] Criar projeto Laravel
- [ ] Configurar ambiente de desenvolvimento
- [ ] Configurar Inertia + Vue + Tailwind
- [ ] Criar estrutura de pastas modular
- [ ] Configurar Git e commit inicial

### 2. Fundação Multitenant (Próxima Semana)
- [ ] Implementar sistema multitenant base
- [ ] Criar tabelas core (tenants, users, subscriptions)
- [ ] Middleware de tenant
- [ ] Testar isolamento

### 3. Autenticação Básica (Semana Seguinte)
- [ ] Tela de login
- [ ] Tela de cadastro
- [ ] Fluxo completo de autenticação
- [ ] Dashboard vazio com layout

### 4. Integração Asaas (Após Autenticação)
- [ ] Setup Asaas
- [ ] Webhooks
- [ ] Sistema de trial
- [ ] Verificação de módulos

### 5. Primeiro Módulo: Cadastros (Após Base)
- [ ] Clientes (tela completa)
- [ ] Produtos (tela completa)
- [ ] Refinar componentes reutilizáveis

---

## 📝 Notas Importantes

### Prioridades
1. **Fundação sólida** - Multitenant + Módulos + Asaas
2. **Core funcional** - Autenticação + Dashboard
3. **Módulos essenciais** - Cadastros + Caixa + Estoque
4. **Módulos avançados** - PDV + Fiscal + Relatórios

### Princípios
- **Desenvolvimento incremental** - Uma tela por vez, perfeita
- **Componentes reutilizáveis** - Evitar duplicação
- **Testes contínuos** - Validar isolamento multitenant sempre
- **Documentação** - Documentar decisões importantes

### Decisões Arquiteturais
- **Multitenant**: Tenant ID em todas as tabelas
- **Módulos**: Sistema flexível de ativação/desativação
- **Frontend**: Inertia.js (SPA sem necessidade de API REST completa)
- **Pagamentos**: Asaas para assinaturas recorrentes

---

**Última Atualização**: Janeiro 2025  
**Próxima Revisão**: Após conclusão de cada fase

