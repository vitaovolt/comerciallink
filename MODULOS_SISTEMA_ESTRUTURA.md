# 📦 Estrutura de Módulos - Sistema de Automação Comercial

## 🎯 Visão Geral

Este documento detalha a estrutura completa de módulos recomendados para um sistema de automação comercial destinado a **pequenos e médios comerciantes**. Os módulos estão organizados por prioridade e categoria, facilitando o planejamento de desenvolvimento incremental.

## 🚀 Resumo Rápido

### ✅ Já Implementado
- ✅ Dashboard
- ✅ Clientes (CRUD completo)
- ✅ Produtos (CRUD completo com variações)
- ✅ Categorias (CRUD completo com hierarquia)
- ✅ Fornecedores (CRUD completo)
- ✅ Estoque (Controle completo de estoque)
- ✅ Configurações (Gerenciamento de módulos e personalizações)

### 🔥 Próximos Módulos Essenciais (Ordem de Implementação Recomendada)
1. ✅ **Estoque** - Controle de mercadorias (COMPLETO)
2. **PDV** - Ponto de venda (interface de vendas)
3. **Caixa** - Controle de caixa
4. **Pedidos** - Gestão de pedidos (balcão/delivery)
5. **Compras** - Gestão de compras

### 📊 Módulos de Gestão (Média Prioridade)
8. **Financeiro** - Contas a pagar/receber, fluxo de caixa
9. **Relatórios** - Relatórios gerenciais
10. **Fiscal** - Emissão de NFe/NFCe

### 🔮 Módulos Complementares (Futuro)
- Marketing (campanhas, cupons, fidelidade)
- E-commerce (loja virtual)
- Delivery (gestão de entregas)
- CRM (gestão de relacionamento)
- API/Integrações

---

## 📋 Categorização dos Módulos

### 🔵 **Core (Base do Sistema)** - Obrigatório
Módulos essenciais que toda empresa precisa para funcionar.

### 🟢 **Essenciais** - Alta Prioridade
Módulos fundamentais para operação comercial básica.

### 🟡 **Importantes** - Média Prioridade
Módulos que agregam valor significativo ao negócio.

### 🟠 **Complementares** - Baixa Prioridade
Módulos que otimizam processos e agregam funcionalidades avançadas.

---

## 🔵 MÓDULOS CORE (Base do Sistema)

### 1. Dashboard ✅ **IMPLEMENTADO**
**Status**: Completo  
**Ordem**: 1  
**Prioridade**: Obrigatório

**Funcionalidades**:
- Visão geral do sistema
- Métricas principais (vendas, estoque, financeiro)
- Gráficos e indicadores
- Notificações importantes
- Resumo de atividades recentes

**Dependências**: Nenhuma

---

## 🟢 MÓDULOS ESSENCIAIS (Alta Prioridade)

### 2. Cadastros ✅ **PARCIALMENTE IMPLEMENTADO**
**Status**: Clientes, Produtos, Categorias e Fornecedores completos  
**Ordem**: 2  
**Prioridade**: Alta

**Sub-módulos**:

#### 2.1. Clientes ✅ **COMPLETO**
- CRUD completo
- Busca e filtros
- Histórico de compras (futuro)
- Grupos/Tags de clientes (futuro)

#### 2.2. Produtos ✅ **COMPLETO**
**Funcionalidades implementadas**:
- ✅ Cadastro completo (nome, descrição, código, código de barras)
- ✅ Categorias e subcategorias (hierarquia)
- ✅ Unidades de medida (UN, KG, LT, etc)
- ✅ Controle de estoque mínimo/máximo
- ✅ Preços (custo, venda, promoção)
- ✅ Variações (tamanho, cor, etc) - CRUD completo
- ✅ Campos fiscais (NCM, CEST, CFOP, CSTs, aliquotas)
- ✅ Dimensões e peso
- ✅ Status (ativo, inativo, destaque)
- ⏳ Imagens múltiplas (tabela criada, upload pendente)
- ⏳ Fornecedores associados (módulo Fornecedores implementado, relacionamento pendente)

**Tabelas**:
- ✅ `produtos` (tenant_id, nome, descricao, codigo, codigo_barras, categoria_id, unidade_medida, preco_custo, preco_venda, estoque_minimo, estoque_maximo, campos fiscais, dimensões, ativo, etc)
- ✅ `produto_variacoes` (tenant_id, produto_id, nome, codigo, codigo_barras, preco_adicional, estoque_atual, ativo, ordem)
- ✅ `produto_imagens` (tabela criada, funcionalidade de upload pendente)

#### 2.2.1. Categorias ✅ **COMPLETO**
**Funcionalidades implementadas**:
- ✅ CRUD completo
- ✅ Hierarquia (categorias principais e subcategorias)
- ✅ Slug automático
- ✅ Ordem de exibição
- ✅ Status ativo/inativo
- ✅ Validação de exclusão (não permite excluir com produtos ou subcategorias)
- ✅ Select com hierarquia visual nos formulários de produtos

**Tabelas**:
- ✅ `categorias` (tenant_id, nome, slug, parent_id, ordem, descricao, ativo)

#### 2.3. Fornecedores ✅ **COMPLETO**
**Funcionalidades implementadas**:
- ✅ CRUD completo
- ✅ Dados básicos (razão social, nome fantasia, CNPJ, inscrição estadual)
- ✅ Contato completo (email, telefone, celular, nome do contato)
- ✅ Endereço completo
- ✅ Dados bancários (banco, agência, conta, tipo de conta, PIX)
- ✅ Busca e filtros (nome, CNPJ, email, telefone)
- ✅ Validação de CNPJ e CEP
- ✅ Status ativo/inativo
- ✅ Soft deletes
- ✅ Link no menu/sidebar para acesso
- ✅ Migration executada e tabela criada no banco de dados
- ⏳ Histórico de compras (futuro - módulo Compras)
- ⏳ Avaliação de fornecedores (futuro)
- ⏳ Produtos associados (futuro - relacionamento com Produtos)

**Tabelas**:
- ✅ `fornecedores` (tenant_id, nome, nome_fantasia, cnpj, inscricao_estadual, email, telefone, celular, contato, endereco, numero, bairro, cidade, estado, cep, complemento, banco, agencia, conta, tipo_conta, pix, observacoes, ativo, created_at, updated_at, deleted_at)
  - Migration: `2025_11_28_120000_create_fornecedores_table.php`
  - Status: ✅ Executada

#### 2.4. Entregadores ⏳ **FUTURO**
**Funcionalidades**:
- Cadastro de entregadores
- Controle de veículos
- Rastreamento de entregas
- Comissões

---

### 3. PDV (Ponto de Venda) ⏳ **PLANEJADO**
**Ordem**: 3  
**Prioridade**: Alta  
**Slug**: `pdv`

**Funcionalidades**:
- Interface de venda rápida
- Scanner de código de barras
- Busca de produtos por nome/código
- Carrinho de compras
- Múltiplas formas de pagamento
- Cálculo de troco
- Impressão de cupom/recibo
- Venda rápida (sem cliente)
- Venda com cliente cadastrado
- Descontos e promoções
- Cancelamento de venda
- Histórico de vendas do dia

**Tabelas**:
- `vendas` (tenant_id, usuario_id, cliente_id, tipo, status, total, desconto, created_at)
- `venda_itens` (tenant_id, venda_id, produto_id, quantidade, preco_unitario, desconto, subtotal)
- `venda_pagamentos` (tenant_id, venda_id, forma_pagamento, valor, parcelas, etc)

**Integrações**:
- Impressora térmica (cupom)
- Balança (peso)
- Leitor de código de barras

---

### 4. Estoque ✅ **IMPLEMENTADO**
**Ordem**: 4  
**Prioridade**: Alta  
**Slug**: `estoque`  
**Status**: Completo

**Funcionalidades Implementadas**:
- ✅ Controle de entrada/saída de estoque
- ✅ Movimentações manuais (ajustes, transferências, perdas, quebras)
- ✅ Alertas de estoque baixo (baseado em estoque mínimo)
- ✅ Inventário (contagem física) - estrutura completa
- ✅ Reservas de estoque (estrutura para pedidos futuros)
- ✅ Histórico completo de movimentações
- ✅ Visualização de estoque por produto
- ✅ Filtros e busca de produtos com estoque
- ✅ Integração com módulo de Produtos
- ✅ Tipos de movimentação: entrada, saída, ajuste, transferência_entrada, transferência_saida, perda, quebra

**Tabelas Criadas**:
- ✅ `estoque_movimentacoes` (tenant_id, produto_id, usuario_id, tipo, quantidade, valor_unitario, estoque_anterior_fisico, estoque_posterior_fisico, estoque_anterior_reservado, estoque_posterior_reservado, estoque_anterior_disponivel, estoque_posterior_disponivel, origem, origem_id, observacoes, dados_extras)
- ✅ `inventarios` (tenant_id, usuario_id, data, status, observacoes)
- ✅ `inventario_itens` (tenant_id, inventario_id, produto_id, quantidade_fisica, quantidade_sistema, diferenca, observacoes)
- ✅ `estoque_reservas` (tenant_id, produto_id, pedido_id, quantidade, status, data_reserva, validade, motivo)

**Models Criados**:
- ✅ `EstoqueMovimentacao` (com trait BelongsToTenant)
- ✅ `Inventario` (com trait BelongsToTenant)
- ✅ `InventarioItem` (com trait BelongsToTenant)
- ✅ `EstoqueReserva` (com trait BelongsToTenant)

**Services**:
- ✅ `EstoqueService` - Métodos: listarProdutosComEstoque, registrarMovimentacao, listarMovimentacoes, findMovimentacao, criarReserva, confirmarReserva, cancelarReserva, getProdutosEstoqueBaixo

**Controllers**:
- ✅ `EstoqueController` - Métodos: index, create, store, show, movimentacoes, showMovimentacao

**Frontend**:
- ✅ `Estoque/Index.vue` - Listagem de produtos com estoque, filtros, alertas de estoque baixo
- ✅ `Estoque/Create.vue` - Formulário para criar movimentação de estoque
- ✅ `Estoque/Show.vue` - Detalhes do estoque de um produto específico
- ✅ `Estoque/Movimentacoes.vue` - Listagem de todas as movimentações
- ✅ `Estoque/ShowMovimentacao.vue` - Detalhes de uma movimentação específica
- ✅ Link no Sidebar para acesso ao módulo

**Rotas**:
- ✅ `GET /estoque` - Listagem de produtos com estoque
- ✅ `GET /estoque/create` - Formulário de nova movimentação
- ✅ `POST /estoque` - Criar movimentação
- ✅ `GET /estoque/{produto}` - Detalhes do estoque de um produto
- ✅ `GET /estoque/movimentacoes` - Listagem de movimentações
- ✅ `GET /estoque/movimentacoes/{movimentacao}` - Detalhes de uma movimentação

**Proteção**:
- ✅ Middleware `module:estoque` aplicado em todas as rotas
- ✅ Bloqueio de acesso quando módulo está inativo

**Tipos de Movimentação Implementados**:
- Entrada: entrada
- Saída: saida
- Ajustes: ajuste
- Transferências: transferencia_entrada, transferencia_saida
- Perdas: perda, quebra

**Observações**:
- ⏳ Movimentações automáticas (vendas, compras) serão implementadas quando os módulos PDV e Compras estiverem prontos
- ⏳ Relatórios de giro de estoque serão implementados no módulo Relatórios
- ⏳ Custo médio ponderado será implementado quando houver integração com compras
- ⏳ Sistema de reservas está pronto para integração com módulo Pedidos

---

### 5. Pedidos ⏳ **PLANEJADO**
**Ordem**: 5  
**Prioridade**: Alta  
**Slug**: `pedidos`

**Funcionalidades**:
- Criação de pedidos (balcão e delivery)
- Gestão de status (pendente, preparando, pronto, entregue, cancelado)
- Controle de entrega
- Integração com estoque (reserva)
- Histórico completo
- Conversão de pedido em venda

**Tabelas**:
- `pedidos` (tenant_id, cliente_id, usuario_id, tipo, status, total, endereco_entrega, prazo_entrega, observacoes)
- `pedido_itens` (tenant_id, pedido_id, produto_id, quantidade, preco_unitario, observacoes)
- `pedido_status_historico` (tenant_id, pedido_id, status, usuario_id, observacoes, created_at)

**Status**:
- Pendente → Preparando → Pronto → Em Entrega → Entregue
- Cancelado (pode ocorrer a qualquer momento)

---

### 6. Caixa ⏳ **PLANEJADO**
**Ordem**: 6  
**Prioridade**: Alta  
**Slug**: `caixa`

**Funcionalidades**:
- Abertura de caixa
- Fechamento de caixa
- Movimentações (sangria, suprimento)
- Controle de saldo em tempo real
- Relatório de fechamento
- Conciliação de pagamentos
- Múltiplos caixas simultâneos
- Controle por turno

**Tabelas**:
- `caixas` (tenant_id, usuario_id, valor_abertura, valor_fechamento, status, data_abertura, data_fechamento)
- `caixa_movimentacoes` (tenant_id, caixa_id, tipo, valor, observacoes, origem)
- `caixa_pagamentos` (tenant_id, caixa_id, venda_id, forma_pagamento, valor)

**Tipos de Movimentação**:
- Abertura, Fechamento, Sangria, Suprimento

---

## 🔧 MÓDULOS DE CONFIGURAÇÃO E SISTEMA

### Configurações ✅ **IMPLEMENTADO**
**Status**: Completo  
**Ordem**: 0 (Sistema)  
**Prioridade**: Obrigatório  
**Slug**: `configuracoes`

**Funcionalidades Implementadas**:
- ✅ Gerenciamento de módulos ativos/inativos por tenant
- ✅ Personalização de configurações por módulo
- ✅ Configuração de tipo de estoque (comum ou com reservas)
- ✅ Interface amigável para ativar/desativar módulos
- ✅ Descrições e avisos informativos sobre cada módulo

**Tabelas Criadas**:
- ✅ `tenant_configurations` (tenant_id, module_slug, key, value, type, description)

**Models Criados**:
- ✅ `TenantConfiguration` (com trait BelongsToTenant)
  - Tipos suportados: string, number, boolean, json
  - Conversão automática de valores baseada no tipo

**Services**:
- ✅ `ConfiguracaoService` - Métodos: get, set, getAll, remove, getEstoqueTipo, setEstoqueTipo

**Controllers**:
- ✅ `ConfiguracaoController` - Métodos: index, toggleModule, updateEstoqueTipo, updateModuleConfig

**Frontend**:
- ✅ `Configuracoes/Index.vue` - Interface completa de gerenciamento
  - Aba "Módulos" - Lista todos os módulos com toggle para ativar/desativar
  - Aba "Geral" - Configurações globais (futuro)
  - Seção "Estoque" - Configuração de tipo de estoque
- ✅ Link no Header (menu do usuário) para acessar configurações

**Rotas**:
- ✅ `GET /configuracoes` - Tela de configurações
- ✅ `POST /configuracoes/modulos/toggle` - Ativar/desativar módulo
- ✅ `POST /configuracoes/estoque/tipo` - Atualizar tipo de estoque
- ✅ `POST /configuracoes/{moduleSlug}` - Atualizar configurações de um módulo

**Observações**:
- Sistema flexível permite adicionar novas configurações por módulo facilmente
- Preparado para implementação de estoque com reservas (físico, reservado, disponível)

---

## 🟡 MÓDULOS IMPORTANTES (Média Prioridade)

### 7. Fiscal ⏳ **PLANEJADO**
**Ordem**: 7  
**Prioridade**: Média  
**Slug**: `fiscal`

**Funcionalidades**:
- Emissão de NFe (Nota Fiscal Eletrônica)
- Emissão de NFCe (Nota Fiscal de Consumidor Eletrônica)
- Integração com FocusNFe ou InvoiCy
- Consulta de status de notas
- Cancelamento de notas
- Carta de Correção
- Impressão de DANFE
- Envio automático por email
- Backup de XMLs
- Relatórios fiscais

**Tabelas**:
- `documentos_fiscais` (tenant_id, tipo, numero, serie, chave_acesso, status, xml, pdf, cliente_id, venda_id)
- `documento_fiscal_itens` (tenant_id, documento_id, produto_id, quantidade, valor_unitario, total)

**Integrações**:
- FocusNFe API
- InvoiCy API

---

### 8. Financeiro ⏳ **PLANEJADO**
**Ordem**: 8  
**Prioridade**: Média  
**Slug**: `financeiro`

**Funcionalidades**:
- Contas a Pagar
- Contas a Receber
- Fluxo de Caixa
- Conciliação bancária
- Categorias financeiras
- Previsão de caixa
- Relatórios DRE
- Controle de inadimplência
- Boletos e boletos gerados
- Integração bancária (futuro)

**Tabelas**:
- `contas_pagar` (tenant_id, fornecedor_id, categoria_id, descricao, valor, data_vencimento, data_pagamento, status, forma_pagamento)
- `contas_receber` (tenant_id, cliente_id, venda_id, categoria_id, descricao, valor, data_vencimento, data_recebimento, status, forma_pagamento)
- `categorias_financeiras` (tenant_id, nome, tipo, parent_id)
- `movimentacoes_financeiras` (tenant_id, tipo, categoria_id, valor, data, observacoes)

---

### 9. Relatórios ⏳ **PLANEJADO**
**Ordem**: 9  
**Prioridade**: Média  
**Slug**: `relatorios`

**Funcionalidades**:
- Relatório de Vendas (diário, semanal, mensal)
- Relatório de Estoque
- Relatório Financeiro
- Relatório de Produtos Mais Vendidos
- Relatório de Clientes
- Relatório de Fornecedores
- Exportação (PDF, Excel, CSV)
- Gráficos e visualizações
- Filtros avançados
- Relatórios personalizados (futuro)

**Relatórios Principais**:
1. Vendas por Período
2. Produtos Mais Vendidos
3. Clientes Mais Frequentes
4. Estoque (atual, mínimo, máximo)
5. Financeiro (entradas, saídas, saldo)
6. Fluxo de Caixa
7. Comissões (entregadores, vendedores)

---

### 10. Compras ⏳ **PLANEJADO**
**Ordem**: 10  
**Prioridade**: Média  
**Slug**: `compras`

**Funcionalidades**:
- Cadastro de requisições de compra
- Orçamentos de fornecedores
- Pedidos de compra
- Recebimento de mercadorias
- Controle de devoluções
- Histórico de compras
- Análise de custos

**Tabelas**:
- `requisicoes_compra` (tenant_id, usuario_id, status, observacoes)
- `requisicao_itens` (tenant_id, requisicao_id, produto_id, quantidade, observacoes)
- `pedidos_compra` (tenant_id, fornecedor_id, usuario_id, status, total, data_entrega_prevista)
- `pedido_compra_itens` (tenant_id, pedido_id, produto_id, quantidade, preco_unitario, total)

---

## 🟠 MÓDULOS COMPLEMENTARES (Baixa Prioridade)

### 11. Marketing ⏳ **FUTURO**
**Ordem**: 11  
**Prioridade**: Baixa  
**Slug**: `marketing`

**Funcionalidades**:
- Campanhas de desconto
- Cupons de desconto
- Programa de fidelidade
- Envio de emails marketing
- SMS marketing (futuro)
- Push notifications (futuro)

---

### 12. E-commerce ⏳ **FUTURO**
**Ordem**: 12  
**Prioridade**: Baixa  
**Slug**: `ecommerce`

**Funcionalidades**:
- Loja virtual integrada
- Catálogo online
- Carrinho de compras
- Checkout
- Integração com gateway de pagamento
- Gestão de pedidos online
- Painel do cliente

---

### 13. Delivery ⏳ **FUTURO**
**Ordem**: 13  
**Prioridade**: Baixa  
**Slug**: `delivery`

**Funcionalidades**:
- Gestão de entregas
- Rastreamento em tempo real
- Integração com apps de entrega
- Controle de entregadores
- Rotas otimizadas (futuro)

---

### 14. CRM ⏳ **FUTURO**
**Ordem**: 14  
**Prioridade**: Baixa  
**Slug**: `crm`

**Funcionalidades**:
- Histórico completo do cliente
- Anotações e tarefas
- Lembretes e follow-ups
- Análise de comportamento
- Segmentação de clientes

---

### 15. API e Integrações ⏳ **FUTURO**
**Ordem**: 15  
**Prioridade**: Baixa  
**Slug**: `integracao`

**Funcionalidades**:
- API REST para integrações
- Webhooks
- Integração com marketplaces (Mercado Livre, Amazon)
- Integração contábil
- Integração com ERPs externos

---

## 📊 Matriz de Priorização

| Módulo | Prioridade | Complexidade | Dependências | Estimativa |
|--------|-----------|--------------|--------------|------------|
| Dashboard | ✅ Completo | Baixa | Nenhuma | - |
| Configurações | ✅ Completo | Média | Nenhuma | - |
| Clientes | ✅ Completo | Média | Nenhuma | - |
| Produtos | ✅ Completo | Alta | Categorias | - |
| Categorias | ✅ Completo | Média | Nenhuma | - |
| Fornecedores | ✅ Completo | Baixa | Nenhuma | - |
| PDV | Alta | Média | Produtos, Estoque | 2-3 semanas |
| Estoque | ✅ Completo | Média | Produtos | - |
| Pedidos | Alta | Média | Produtos, Estoque, Clientes | 1-2 semanas |
| Caixa | Alta | Baixa | Vendas | 1 semana |
| Fiscal | Média | Alta | Vendas, Integração Externa | 2-3 semanas |
| Financeiro | Média | Média | Vendas, Compras | 2 semanas |
| Relatórios | Média | Baixa | Todos os módulos | 1-2 semanas |
| Compras | Média | Média | Produtos, Fornecedores, Estoque | 2 semanas |
| Fornecedores | ✅ Completo | Baixa | Nenhuma | - |

---

## 🗺️ Roadmap Sugerido de Implementação

### FASE 1: Base Comercial (Meses 1-3)
1. ✅ Dashboard
2. ✅ Clientes
3. ✅ **Produtos** (completo)
4. ✅ **Categorias** (completo)
5. ✅ **Fornecedores** (completo)
6. ✅ **Estoque** (completo)
7. ✅ **Configurações** (completo)

### FASE 2: Operações de Venda (Meses 4-6)
6. **PDV**
7. **Pedidos**
8. **Caixa**

### FASE 3: Gestão Avançada (Meses 7-9)
9. **Financeiro**
10. **Compras**
11. **Relatórios**

### FASE 4: Integrações (Meses 10-12)
12. **Fiscal**
13. **E-commerce** (opcional)
14. **Marketing** (opcional)

---

## 📝 Observações Importantes

### Padrões a Seguir
1. Todos os módulos devem:
   - Usar isolamento multitenant (trait BelongsToTenant)
   - Seguir estrutura Service → Controller → Request
   - Ter validações robustas
   - Usar componentes reutilizáveis no frontend
   - Ter soft deletes quando apropriado
   - **⚠️ TER LINK/MENU DE ACESSO** - Todo módulo implementado DEVE ter um link no menu/sidebar para que o usuário possa acessá-lo facilmente
   - **⚠️ TER PROTEÇÃO DE ACESSO** - Todas as rotas devem usar middleware `module:nome-do-modulo` para bloquear acesso quando módulo está inativo

2. Tabelas sempre incluir:
   - `tenant_id` (foreign key)
   - `created_at`, `updated_at`
   - Índices apropriados

3. Frontend sempre incluir:
   - DataTable para listagens
   - Formulários responsivos
   - Validações client-side
   - Feedback visual (toast)
   - **⚠️ Link no menu/sidebar** - Adicionar link no componente Sidebar (`resources/js/Shared/Components/Sidebar.vue`) para acesso ao módulo
   - **⚠️ Sidebar dinâmico** - O Sidebar já está configurado para mostrar apenas módulos ativos automaticamente

4. Rotas sempre incluir:
   - **⚠️ Middleware de módulo** - Usar `->middleware('module:nome-do-modulo')` para proteger rotas
   - Rotas específicas ANTES de rotas com parâmetros para evitar conflitos

### Dependências Críticas
- **Produtos** é base para: Estoque, PDV, Pedidos, Compras, Fiscal
- **Fornecedores** é base para: Compras, Financeiro (contas a pagar)
- **Estoque** depende de: Produtos
- **PDV** depende de: Produtos, Estoque
- **Pedidos** depende de: Produtos, Estoque, Clientes
- **Compras** depende de: Produtos, Fornecedores, Estoque
- **Financeiro** depende de: Vendas (PDV), Compras

### ⚠️ Checklist de Implementação de Módulo
Ao implementar um novo módulo, garantir que TODOS os itens abaixo foram concluídos:

1. **Backend**:
   - [ ] Migration criada
   - [ ] **⚠️ Migration EXECUTADA** (`php artisan migrate`) - **CRÍTICO**: Sem executar a migration, a tabela não existe e o módulo não funcionará
   - [ ] Model com trait BelongsToTenant
   - [ ] Service com métodos CRUD
   - [ ] Controller estendendo TenantController
   - [ ] Requests de validação (Store e Update)
   - [ ] Rotas resource adicionadas em `routes/web.php`
   - [ ] **⚠️ Rotas protegidas com middleware** - Usar `Route::middleware('module:nome-do-modulo')->group()` para proteger todas as rotas do módulo

2. **Frontend**:
   - [ ] Página Index.vue (listagem com DataTable)
   - [ ] Página Create.vue (formulário de criação)
   - [ ] Página Edit.vue (formulário de edição)
   - [ ] Página Show.vue (visualização detalhada)
   - [ ] **⚠️ Link adicionado no Sidebar** (`resources/js/Shared/Components/Sidebar.vue`)

3. **Validações**:
   - [ ] Validações backend (Requests)
   - [ ] Validações frontend (máscaras, formatação)
   - [ ] Mensagens de erro personalizadas

4. **Testes**:
   - [ ] Testar criação de registro
   - [ ] Testar edição de registro
   - [ ] Testar exclusão (soft delete)
   - [ ] Testar busca e filtros
   - [ ] Testar isolamento multitenant
   - [ ] **⚠️ Verificar se acessa a página sem erros** - Testar se a migration foi executada corretamente

**IMPORTANTE**: 
- Um módulo só está completo quando o usuário consegue acessá-lo facilmente através do menu/sidebar. Sem link de acesso, o módulo não está funcional do ponto de vista do usuário final.
- **SEMPRE executar a migration após criá-la**. Use `php artisan migrate` ou `php artisan migrate:status` para verificar se há migrations pendentes.
- **SEMPRE proteger rotas com middleware de módulo**. Isso garante que usuários não possam acessar módulos inativos diretamente pela URL.
- O Sidebar já está configurado para mostrar apenas módulos ativos automaticamente, mas a proteção nas rotas é essencial para segurança.

---

---

## 📊 Resumo Executivo - Visão Geral dos Módulos

### Tabela Resumo

| # | Módulo | Status | Prioridade | Complexidade | Dependências | Estimativa |
|---|--------|--------|-----------|--------------|--------------|------------|
| 1 | Dashboard | ✅ Completo | Obrigatório | Baixa | Nenhuma | - |
| 0 | Configurações | ✅ Completo | Obrigatório | Média | Nenhuma | - |
| 2.1 | Clientes | ✅ Completo | Alta | Média | Nenhuma | - |
| 2.2 | Produtos | ✅ Completo | Alta | Alta | Categorias | - |
| 2.2.1 | Categorias | ✅ Completo | Alta | Média | Nenhuma | - |
| 2.3 | Fornecedores | ✅ Completo | Média | Baixa | Nenhuma | - |
| 2.4 | Entregadores | ⏳ Futuro | Baixa | Baixa | Pedidos | 1 semana |
| 3 | PDV | ⏳ Planejado | Alta | Média | Produtos, Estoque | 2-3 semanas |
| 4 | Estoque | ✅ Completo | Alta | Média | Produtos | - |
| 5 | Pedidos | ⏳ Planejado | Alta | Média | Produtos, Estoque, Clientes | 1-2 semanas |
| 6 | Caixa | ⏳ Planejado | Alta | Baixa | Vendas (PDV) | 1 semana |
| 7 | Fiscal | ⏳ Planejado | Média | Alta | Vendas, Integração Externa | 2-3 semanas |
| 8 | Financeiro | ⏳ Planejado | Média | Média | Vendas, Compras | 2 semanas |
| 9 | Relatórios | ⏳ Planejado | Média | Baixa | Todos os módulos | 1-2 semanas |
| 10 | Compras | ⏳ Planejado | Média | Média | Produtos, Fornecedores | 2 semanas |
| 11 | Marketing | ⏳ Futuro | Baixa | Média | Clientes, Vendas | 2 semanas |
| 12 | E-commerce | ⏳ Futuro | Baixa | Alta | Produtos, Pedidos | 4-6 semanas |
| 13 | Delivery | ⏳ Futuro | Baixa | Média | Pedidos, Entregadores | 2 semanas |
| 14 | CRM | ⏳ Futuro | Baixa | Média | Clientes | 2 semanas |
| 15 | API/Integrações | ⏳ Futuro | Baixa | Alta | Todos os módulos | 3-4 semanas |

### Legenda de Status
- ✅ **Completo**: Módulo totalmente implementado e testado
- ⏳ **Planejado**: Módulo definido e pronto para implementação
- 🔮 **Futuro**: Módulo identificado para implementação futura

### Legenda de Prioridade
- **Obrigatório**: Base do sistema, sempre necessário
- **Alta**: Essencial para operação comercial
- **Média**: Importante para gestão eficiente
- **Baixa**: Complementar, melhora processos

---

## 🎯 Recomendações de Implementação

### Próximos Passos Imediatos
1. ✅ **Produtos** - Base para outros módulos (Estoque, PDV, Pedidos) - **COMPLETO**
2. ✅ **Categorias** - Organização hierárquica de produtos - **COMPLETO**
3. ✅ **Fornecedores** - Necessário para Compras - **COMPLETO**
4. ✅ **Estoque** - Fundamental para controle de mercadorias - **COMPLETO**
5. ✅ **Configurações** - Gerenciamento de módulos e personalizações - **COMPLETO**
6. **PDV** - Interface principal de vendas

### Sequência Sugerida (MVP - Mínimo Produto Viável)
1. ✅ Dashboard
2. ✅ Clientes  
3. ✅ **Produtos** (completo)
4. ✅ **Categorias** (completo)
5. ✅ **Fornecedores** (completo)
6. ✅ **Estoque** (completo)
7. ✅ **Configurações** (completo)
8. **PDV** ← Próximo
9. **Caixa**
10. **Pedidos**

Com esses módulos, o sistema já estará funcional para operação comercial básica.

---

## 📚 Referências e Pesquisa

Baseado em pesquisa sobre:
- Sistemas ERP para pequenos e médios comerciantes
- Melhores práticas de automação comercial
- Necessidades de mercado identificadas
- Módulos comuns em sistemas comerciais brasileiros

**Fontes consultadas**:
- Análise de sistemas como Bling, Omie, TOTVS
- Requisitos de pequenos comerciantes
- Funcionalidades essenciais identificadas no mercado

---

**Criado em**: 27 de Novembro de 2025  
**Última Atualização**: 1 de Dezembro de 2025  
**Status**: Versão 1.3 - Estoque e Configurações implementados, Sistema de Proteção de Módulos

**Histórico de Atualizações**:
- **v1.2** (28/11/2025): Módulo Fornecedores implementado completamente
  - CRUD completo com validações
  - Link adicionado no menu/sidebar
  - Migration executada e tabela criada
  - Checklist de implementação atualizado com nota sobre execução de migrations

- **v1.3** (01/12/2025): Módulo Estoque e Sistema de Configurações implementados
  - **Módulo Estoque**:
    - ✅ Migrations criadas e executadas (estoque_movimentacoes, inventarios, inventario_itens, estoque_reservas)
    - ✅ Models criados (EstoqueMovimentacao, Inventario, InventarioItem, EstoqueReserva)
    - ✅ EstoqueService com métodos completos de gerenciamento
    - ✅ EstoqueController com todas as rotas necessárias
    - ✅ Frontend completo (Index, Create, Show, Movimentacoes, ShowMovimentacao)
    - ✅ Link no Sidebar para acesso
    - ✅ Rotas protegidas com middleware `module:estoque`
    - ✅ Integração com módulo de Produtos
    - ✅ Tipos de movimentação: entrada, saída, ajuste, transferência, perda, quebra
    - ✅ Sistema de inventário e reservas preparado para integração futura
  
  - **Sistema de Configurações**:
    - ✅ Migration tenant_configurations criada e executada
    - ✅ Model TenantConfiguration com suporte a tipos (string, number, boolean, json)
    - ✅ ConfiguracaoService para gerenciar configurações por tenant e módulo
    - ✅ ConfiguracaoController para gerenciar módulos e configurações
    - ✅ Frontend Configuracoes/Index.vue com interface completa
    - ✅ Link no Header (menu do usuário) para acessar configurações
    - ✅ Toggle para ativar/desativar módulos
    - ✅ Configuração de tipo de estoque (comum ou com reservas)
    - ✅ Sistema flexível para adicionar novas configurações por módulo
  
  - **Sidebar Dinâmico**:
    - ✅ Sidebar ajustado para ler módulos ativos de `page.props.modules`
    - ✅ Links fixos condicionais (Clientes, Produtos, etc. só aparecem se módulo `cadastros` estiver ativo)
    - ✅ Link Estoque só aparece se módulo `estoque` estiver ativo
    - ✅ Módulos dinâmicos aparecem automaticamente quando ativos
  
  - **Proteção de Módulos**:
    - ✅ Middleware `CheckModuleAccess` registrado como alias `module`
    - ✅ Rotas protegidas com `->middleware('module:nome-do-modulo')`
    - ✅ Redirecionamento amigável para página de configurações quando módulo inativo
    - ✅ Mensagens flash exibidas automaticamente no Toast
    - ✅ Layout Authenticated configurado para ler e exibir mensagens flash
  
  - **Melhorias Gerais**:
    - ✅ Documentação atualizada com todas as implementações
    - ✅ Checklist de implementação atualizado com proteção de rotas
    - ✅ Padrões atualizados com requisitos de middleware

