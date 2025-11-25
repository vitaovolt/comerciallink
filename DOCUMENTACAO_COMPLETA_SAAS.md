# 📚 Documentação Completa do Sistema Sabor & Arte
## Base para Desenvolvimento SaaS Multitenant

**Versão**: 1.0.0  
**Data**: Janeiro 2025  
**Objetivo**: Documentação completa do sistema atual para servir como base para desenvolvimento de versão SaaS multitenant

---

## 📑 Índice

1. [Visão Geral do Sistema](#1-visão-geral-do-sistema)
2. [Arquitetura Técnica](#2-arquitetura-técnica)
3. [Modelo de Dados](#3-modelo-de-dados)
4. [Regras de Negócio](#4-regras-de-negócio)
5. [Fluxos Principais](#5-fluxos-principais)
6. [Integrações Externas](#6-integrações-externas)
7. [Estrutura de Código](#7-estrutura-de-código)
8. [Configurações e Ambiente](#8-configurações-e-ambiente)
9. [Sistema de Autenticação](#9-sistema-de-autenticação)
10. [Sistema de Filas e Jobs](#10-sistema-de-filas-e-jobs)
11. [Considerações para SaaS Multitenant](#11-considerações-para-saas-multitenant)

---

## 1. Visão Geral do Sistema

### 1.1. Contexto do Negócio

O **Sistema de Gestão Sabor & Arte** é uma aplicação web completa desenvolvida para gerenciar uma rotisserie, oferecendo controle total sobre:

- **Vendas**: PDV (Point of Sale) com scanner de código de barras
- **Pedidos**: Gestão completa de pedidos (balcão e delivery)
- **Estoque**: Controle rigoroso de produtos perecíveis
- **Caixa**: Controle financeiro diário com abertura/fechamento
- **Relatórios**: Análises gerenciais e operacionais
- **Documentos Fiscais**: Emissão de NFe e NFCe (FocusNFe e InvoiCy)

### 1.2. Características do Negócio

- **Tipo**: Rotisserie (restaurante especializado em carnes assadas)
- **Operação**: Vendas no balcão e delivery
- **Horário**: Funcionamento noturno (18h às 23h)
- **Produtos**: Frango assado, carnes, acompanhamentos, bebidas, sobremesas
- **Estoque**: Controle por peso (kg) e por unidade
- **Entregas**: Raio de 5km com entregadores próprios

### 1.3. Usuários do Sistema

- **Administradores**: Acesso total ao sistema
- **Funcionários**: Operação do PDV e gestão de pedidos
- **Entregadores**: Gestão de entregas (futuro)

---

## 2. Arquitetura Técnica

### 2.1. Stack Tecnológica

#### Backend
- **Framework**: Laravel 12
- **Linguagem**: PHP 8.2+
- **Banco de Dados**: PostgreSQL
- **ORM**: Eloquent
- **Autenticação**: Laravel Sanctum
- **Filas**: Laravel Queue (database driver)

#### Frontend
- **Framework**: Vue.js 3 (Composition API)
- **SPA**: Inertia.js (sem necessidade de API REST)
- **CSS**: Tailwind CSS
- **Ícones**: Heroicons
- **Gráficos**: Chart.js
- **Build Tool**: Vite

#### Ferramentas de Desenvolvimento
- **Package Manager PHP**: Composer
- **Package Manager JS**: npm
- **Controle de Versão**: Git
- **Testes**: PHPUnit, Laravel Dusk

### 2.2. Padrões Arquiteturais

#### MVC (Model-View-Controller)
- **Models**: Entidades do banco de dados (Eloquent)
- **Views**: Interface do usuário (Vue.js + Inertia)
- **Controllers**: Lógica de controle e coordenação

#### Service Layer
- **Lógica de Negócio**: Centralizada em services
- **Reutilização**: Lógica compartilhada entre controllers
- **Testabilidade**: Fácil de testar isoladamente

#### Repository Pattern (Parcial)
- Alguns services funcionam como repositories
- Abstração entre lógica de negócio e acesso a dados

#### Component-Based Architecture (Frontend)
- **Modularidade**: Componentes Vue reutilizáveis
- **Composables**: Lógica reutilizável Vue
- **Layouts**: Layouts base para páginas

### 2.3. Estrutura de Pastas

```
sabor-e-arte/
├── app/
│   ├── Console/Commands/     # Comandos Artisan personalizados
│   ├── Http/
│   │   ├── Controllers/      # Controladores da API e web
│   │   └── Middleware/       # Middlewares customizados
│   ├── Jobs/                 # Jobs assíncronos (filas)
│   ├── Models/               # Modelos Eloquent (entidades)
│   ├── Services/             # Lógica de negócio centralizada
│   │   ├── FocusNFe/         # Serviços FocusNFe
│   │   └── InvoiCy/          # Serviços InvoiCy
│   └── Providers/            # Service Providers do Laravel
├── database/
│   ├── migrations/           # Migrações do banco de dados
│   ├── seeders/              # Dados iniciais e de teste
│   └── factories/            # Factories para testes
├── resources/
│   ├── js/
│   │   ├── Components/       # Componentes Vue reutilizáveis
│   │   ├── Pages/            # Páginas da aplicação
│   │   ├── Layouts/          # Layouts base
│   │   └── Composables/      # Lógica reutilizável Vue
│   └── views/                # Views Blade (templates)
├── routes/
│   ├── web.php               # Rotas web
│   ├── api.php               # Rotas API
│   └── auth.php              # Rotas de autenticação
├── config/                   # Arquivos de configuração
├── storage/                   # Arquivos de storage e logs
└── tests/                    # Testes automatizados
```

### 2.4. Fluxo de Dados

```
Request HTTP
    ↓
Laravel Router
    ↓
Middleware (Auth, CSRF, etc)
    ↓
Controller
    ↓
Service (Lógica de Negócio)
    ↓
Model (Acesso ao Banco)
    ↓
Response (JSON/Inertia)
    ↓
Frontend Vue.js
    ↓
Atualização da Interface
```

---

## 3. Modelo de Dados

### 3.1. Entidades Principais

#### Users (Usuários)
**Tabela**: `users`

| Campo | Tipo | Descrição | Relacionamentos |
|-------|------|-----------|-----------------|
| `id` | bigint | Chave primária | - |
| `username` | string | Nome de usuário único | - |
| `email` | string | Email único | - |
| `password` | string | Senha criptografada (bcrypt) | - |
| `is_admin` | boolean | Flag de administrador | - |
| `created_at` | timestamp | Data de criação | - |
| `updated_at` | timestamp | Data de atualização | - |

**Relacionamentos**:
- `hasMany` Caixas (caixas abertos/fechados)
- `hasMany` Pedidos (pedidos criados)
- `hasMany` MovimentacoesCaixa

**Regras**:
- Login pode ser feito com `username` ou `email`
- Senhas são criptografadas com bcrypt
- Apenas admins podem gerenciar usuários

---

#### Pedidos (Pedidos)
**Tabela**: `pedidos`

| Campo | Tipo | Descrição | Relacionamentos |
|-------|------|-----------|-----------------|
| `id` | bigint | Chave primária | - |
| `numero_pedido` | string | Número único do pedido | - |
| `cliente_id` | bigint | FK para Cliente | `belongsTo` Cliente |
| `data_pedido` | datetime | Data/hora do pedido | - |
| `status` | enum | Status do pedido | - |
| `tipo` | enum | Balcão ou Delivery | - |
| `tipo_operacao` | enum | Pedido ou Venda Direta | - |
| `entregador_id` | bigint | FK para Entregador | `belongsTo` Entregador |
| `taxa_entrega` | decimal | Taxa de entrega (delivery) | - |
| `valor_total` | decimal | Valor total do pedido | - |
| `forma_pagamento` | enum | Dinheiro, Cartão, PIX | - |
| `valor_recebido` | decimal | Valor recebido | - |
| `troco` | decimal | Valor do troco | - |
| `pago` | boolean | Se foi pago | - |
| `observacoes` | text | Observações do pedido | - |
| `created_by` | bigint | FK para User (criador) | `belongsTo` User |
| `updated_by` | bigint | FK para User (atualizador) | `belongsTo` User |
| `endereco_entrega` | string | Endereço completo | - |
| `numero_entrega` | string | Número do endereço | - |
| `bairro_entrega` | string | Bairro | - |
| `cidade_entrega` | string | Cidade | - |
| `estado_entrega` | string | Estado (UF) | - |
| `cep_entrega` | string | CEP | - |
| `complemento_entrega` | string | Complemento | - |
| `telefone_entrega` | string | Telefone de entrega | - |

**Status Possíveis**:
- `aberto` - Pedido criado, aguardando validação
- `validado` - Pedido validado, em preparo
- `saiu_entrega` - Pedido saiu para entrega (delivery)
- `entregue` - Pedido entregue/finalizado
- `cancelado` - Pedido cancelado

**Tipos**:
- `balcao` - Cliente retira no local
- `delivery` - Entrega no endereço

**Tipo Operação**:
- `pedido` - Pedido normal
- `venda_direta` - Venda direta no PDV

**Relacionamentos**:
- `belongsTo` Cliente
- `belongsTo` User (criador)
- `belongsTo` User (atualizador)
- `belongsTo` Entregador
- `hasMany` ItemPedido
- `hasMany` Reserva
- `hasMany` DocumentoFiscal
- `hasMany` ConversaoPedido

**Regras de Negócio**:
- Pedidos delivery sempre precisam de endereço completo
- Taxa de entrega só é aplicada para delivery
- Valor total = soma dos itens + taxa de entrega
- Troco = valor_recebido - valor_total
- Pedidos com produtos de retirada local seguem fluxo especial

---

#### ItemPedido (Itens de Pedido)
**Tabela**: `item_pedidos`

| Campo | Tipo | Descrição | Relacionamentos |
|-------|------|-----------|-----------------|
| `id` | bigint | Chave primária | - |
| `pedido_id` | bigint | FK para Pedido | `belongsTo` Pedido |
| `produto_id` | bigint | FK para Produto | `belongsTo` Produto |
| `identificador_leitura` | string | ID único da leitura | - |
| `quantidade` | decimal | Quantidade do item | - |
| `valor_unitario` | decimal | Valor unitário | - |
| `valor_total` | decimal | Valor total do item | - |
| `observacoes` | text | Observações do item | - |
| `created_at` | timestamp | Data de criação | - |
| `updated_at` | timestamp | Data de atualização | - |

**Identificador de Leitura**: Campo único para distinguir leituras separadas do mesmo produto no mesmo pedido (usado em scanner de código de barras).

**Relacionamentos**:
- `belongsTo` Pedido
- `belongsTo` Produto

**Regras**:
- Quantidade mínima: 0.001
- Valor total = quantidade × valor_unitario
- Cada item pode ter observações específicas

---

#### Produtos (Produtos)
**Tabela**: `produtos`

| Campo | Tipo | Descrição | Relacionamentos |
|-------|------|-----------|-----------------|
| `id` | bigint | Chave primária | - |
| `codigo` | string | Código interno | - |
| `codigo_barras` | string | Código de barras | - |
| `descricao` | string | Nome/descrição do produto | - |
| `categoria_id` | bigint | FK para Categoria | `belongsTo` Categoria |
| `preco_kilo` | decimal | Preço por kg (se aplicável) | - |
| `unidade_medida` | string | Unidade (kg, unidade) | - |
| `requer_retirada_local` | boolean | Se requer retirada no local | - |
| `ativo` | boolean | Status do produto | - |
| `controla_estoque` | boolean | Se controla estoque | - |
| `ncm` | string | NCM fiscal | - |
| `cfop` | string | CFOP fiscal | - |
| `csosn` | string | CSOSN fiscal | - |
| `cst` | string | CST fiscal | - |
| `cest` | string | CEST fiscal | - |

**Relacionamentos**:
- `belongsTo` Categoria
- `hasOne` Estoque
- `hasMany` ItemPedido
- `hasMany` MovimentacoesEstoque
- `hasMany` Reserva

**Regras**:
- Produtos podem ser vendidos por peso (kg) ou unidade
- Produtos com `requer_retirada_local = true` seguem fluxo especial
- Produtos com `controla_estoque = false` não afetam estoque
- Código de barras pode ser espelhado do código interno

---

#### Estoque (Controle de Estoque)
**Tabela**: `estoques`

| Campo | Tipo | Descrição | Relacionamentos |
|-------|------|-----------|-----------------|
| `id` | bigint | Chave primária | - |
| `produto_id` | bigint | FK para Produto | `belongsTo` Produto |
| `estoque_fisico` | decimal | Quantidade física | - |
| `estoque_reservado` | decimal | Quantidade reservada | - |
| `estoque_disponivel` | decimal | Quantidade disponível | - |
| `estoque_minimo` | decimal | Estoque mínimo | - |
| `ultima_movimentacao` | datetime | Última movimentação | - |
| `data_atualizacao` | datetime | Data de atualização | - |
| `updated_by` | bigint | FK para User | `belongsTo` User |

**Cálculo**:
- `estoque_disponivel = estoque_fisico - estoque_reservado`

**Relacionamentos**:
- `belongsTo` Produto
- `belongsTo` User (atualizador)
- `hasMany` MovimentacoesEstoque
- `hasMany` Reserva

**Regras**:
- Estoque disponível nunca pode ser negativo
- Reservas são feitas antes da confirmação
- Confirmação de reserva deduz estoque físico
- Cancelamento de reserva libera estoque disponível

**Tipos de Movimentação**:
- `entrada` - Entrada de estoque
- `saida` - Saída de estoque
- `reserva` - Reserva de estoque
- `confirmacao_reserva` - Confirmação de reserva
- `cancelamento_reserva` - Cancelamento de reserva
- `ajuste` - Ajuste manual

---

#### Caixa (Controle Financeiro)
**Tabela**: `caixas`

| Campo | Tipo | Descrição | Relacionamentos |
|-------|------|-----------|-----------------|
| `id` | bigint | Chave primária | - |
| `usuario_id` | bigint | FK para User | `belongsTo` User |
| `valor_abertura` | decimal | Valor inicial | - |
| `valor_fechamento` | decimal | Valor final | - |
| `valor_esperado` | decimal | Valor esperado | - |
| `diferenca` | decimal | Diferença encontrada | - |
| `observacoes_fechamento` | text | Observações | - |
| `status` | enum | Aberto ou Fechado | - |
| `data_abertura` | datetime | Data de abertura | - |
| `data_fechamento` | datetime | Data de fechamento | - |
| `ip_abertura` | string | IP de abertura | - |
| `ip_fechamento` | string | IP de fechamento | - |

**Status**:
- `aberto` - Caixa ativo
- `fechado` - Caixa fechado

**Relacionamentos**:
- `belongsTo` User
- `hasMany` MovimentacoesCaixa

**Regras**:
- Apenas um caixa pode estar aberto por vez
- Valor mínimo de abertura: R$ 50,00
- Tolerância de diferença: R$ 5,00
- Não pode fechar caixa com pedidos pendentes
- Saldo atual = valor_abertura + vendas + suprimentos - sangrias

---

#### MovimentacoesCaixa
**Tabela**: `movimentacoes_caixas`

| Campo | Tipo | Descrição |
|-------|------|-----------|
| `id` | bigint | Chave primária |
| `caixa_id` | bigint | FK para Caixa |
| `tipo` | enum | Entrada ou Saída |
| `valor` | decimal | Valor da movimentação |
| `forma_pagamento` | enum | Dinheiro, Cartão, PIX, Suprimento, Sangria |
| `observacoes` | text | Observações |
| `pedido_id` | bigint | FK para Pedido (se aplicável) |
| `created_at` | timestamp | Data da movimentação |

**Tipos**:
- `entrada` - Entrada de dinheiro (vendas, suprimentos)
- `saida` - Saída de dinheiro (sangrias)

**Formas de Pagamento**:
- `dinheiro` - Pagamento em dinheiro
- `cartao` - Pagamento com cartão
- `pix` - Pagamento via PIX
- `suprimento` - Suprimento de caixa
- `sangria` - Sangria de caixa

---

#### MovimentacoesEstoque
**Tabela**: `movimentacoes_estoques`

| Campo | Tipo | Descrição |
|-------|------|-----------|
| `id` | bigint | Chave primária |
| `produto_id` | bigint | FK para Produto |
| `pedido_id` | bigint | FK para Pedido (se aplicável) |
| `usuario_id` | bigint | FK para User |
| `tipo` | enum | Tipo de movimentação |
| `quantidade` | decimal | Quantidade movimentada |
| `estoque_anterior_fisico` | decimal | Estoque físico antes |
| `estoque_anterior_reservado` | decimal | Estoque reservado antes |
| `estoque_anterior_disponivel` | decimal | Estoque disponível antes |
| `estoque_posterior_fisico` | decimal | Estoque físico depois |
| `estoque_posterior_reservado` | decimal | Estoque reservado depois |
| `estoque_posterior_disponivel` | decimal | Estoque disponível depois |
| `motivo` | string | Motivo da movimentação |
| `dados_extras` | json | Dados extras |
| `created_at` | timestamp | Data da movimentação |

**Tipos de Movimentação**:
- `entrada` - Entrada de estoque
- `saida` - Saída de estoque
- `reserva` - Reserva de estoque
- `confirmacao_reserva` - Confirmação de reserva
- `cancelamento_reserva` - Cancelamento de reserva
- `ajuste` - Ajuste manual

---

#### Clientes
**Tabela**: `clientes`

| Campo | Tipo | Descrição | Relacionamentos |
|-------|------|-----------|-----------------|
| `id` | bigint | Chave primária | - |
| `nome` | string | Nome completo | - |
| `telefone` | string | Telefone de contato | - |
| `email` | string | Email (opcional) | - |
| `cpf` | string | CPF (opcional) | - |
| `endereco` | text | Endereço completo | - |
| `numero` | string | Número do endereço | - |
| `bairro` | string | Bairro | - |
| `cidade` | string | Cidade | - |
| `estado` | string | Estado (UF) | - |
| `cep` | string | CEP | - |
| `complemento` | string | Complemento | - |
| `observacoes` | text | Observações | - |
| `ativo` | boolean | Status do cliente | - |

**Relacionamentos**:
- `hasMany` Pedidos

---

#### Entregadores
**Tabela**: `entregadores`

| Campo | Tipo | Descrição | Relacionamentos |
|-------|------|-----------|-----------------|
| `id` | bigint | Chave primária | - |
| `nome` | string | Nome completo | - |
| `cpf` | string | CPF único | - |
| `cnh` | string | CNH | - |
| `veiculo` | string | Veículo utilizado | - |
| `comissao` | decimal | Percentual de comissão | - |
| `ativo` | boolean | Status do entregador | - |

**Relacionamentos**:
- `hasMany` Pedidos

**Regras**:
- Comissão padrão: 10% do valor do pedido
- CPF deve ser único

---

#### Categorias
**Tabela**: `categorias`

| Campo | Tipo | Descrição | Relacionamentos |
|-------|------|-----------|-----------------|
| `id` | bigint | Chave primária | - |
| `descricao` | string | Nome da categoria | - |
| `ativo` | boolean | Status da categoria | - |

**Relacionamentos**:
- `hasMany` Produtos

**Categorias Principais**:
- Carnes
- Acompanhamentos
- Bebidas
- Sobremesas

---

#### DocumentoFiscal
**Tabela**: `documentos_fiscais`

| Campo | Tipo | Descrição | Relacionamentos |
|-------|------|-----------|-----------------|
| `id` | bigint | Chave primária | - |
| `pedido_id` | bigint | FK para Pedido | `belongsTo` Pedido |
| `tipo_documento` | enum | NFe, NFCe, NFS | - |
| `numero_documento` | string | Número do documento | - |
| `serie` | string | Série do documento | - |
| `chave_acesso` | string | Chave de acesso | - |
| `protocolo` | string | Protocolo de autorização | - |
| `status` | enum | Status do documento | - |
| `status_sefaz` | string | Status na SEFAZ | - |
| `data_emissao` | datetime | Data de emissão | - |
| `data_autorizacao` | datetime | Data de autorização | - |
| `data_cancelamento` | datetime | Data de cancelamento | - |
| `valor_total` | decimal | Valor total | - |
| `xml_autorizado` | json | XML autorizado | - |
| `xml_cancelado` | json | XML cancelado | - |
| `justificativa_cancelamento` | text | Justificativa | - |
| `observacoes` | text | Observações | - |
| `ambiente` | enum | Homologação ou Produção | - |
| `created_by` | bigint | FK para User | `belongsTo` User |
| `updated_by` | bigint | FK para User | `belongsTo` User |

**Tipos de Documento**:
- `nfe` - Nota Fiscal Eletrônica
- `nfce` - Nota Fiscal de Consumidor Eletrônica
- `nfs` - Nota Fiscal de Serviços

**Status**:
- `processando` - Em processamento
- `enviado` - Enviado para SEFAZ
- `autorizado` - Autorizado pela SEFAZ
- `rejeitado` - Rejeitado pela SEFAZ
- `cancelado` - Cancelado
- `inutilizado` - Inutilizado

**Ambiente**:
- `homologacao` - Ambiente de homologação
- `producao` - Ambiente de produção

**Relacionamentos**:
- `belongsTo` Pedido
- `belongsTo` User (criador)
- `belongsTo` User (atualizador)
- `hasMany` StatusDocumentoFiscal

---

#### Reserva
**Tabela**: `reservas`

| Campo | Tipo | Descrição | Relacionamentos |
|-------|------|-----------|-----------------|
| `id` | bigint | Chave primária | - |
| `produto_id` | bigint | FK para Produto | `belongsTo` Produto |
| `pedido_id` | bigint | FK para Pedido | `belongsTo` Pedido |
| `quantidade` | decimal | Quantidade reservada | - |
| `status` | enum | Ativa ou Cancelada | - |
| `data_reserva` | datetime | Data da reserva | - |
| `motivo` | string | Motivo da reserva | - |

**Status**:
- `ativa` - Reserva ativa
- `cancelada` - Reserva cancelada
- `confirmada` - Reserva confirmada (estoque deduzido)

**Relacionamentos**:
- `belongsTo` Produto
- `belongsTo` Pedido

---

### 3.2. Diagrama de Relacionamentos

```
Users (1) ←→ (N) Caixas
Users (1) ←→ (N) Pedidos (criador)
Users (1) ←→ (N) Pedidos (atualizador)
Users (1) ←→ (N) Estoques (atualizador)

Clientes (1) ←→ (N) Pedidos
Entregadores (1) ←→ (N) Pedidos

Pedidos (1) ←→ (N) ItemPedidos
Pedidos (1) ←→ (N) Reservas
Pedidos (1) ←→ (N) DocumentosFiscais
Pedidos (1) ←→ (N) ConversoesPedido

Produtos (1) ←→ (N) ItemPedidos
Produtos (1) ←→ (1) Estoque
Produtos (1) ←→ (N) MovimentacoesEstoque
Produtos (1) ←→ (N) Reservas

Categorias (1) ←→ (N) Produtos

Caixas (1) ←→ (N) MovimentacoesCaixa
MovimentacoesCaixa (N) ←→ (1) Pedidos (opcional)

Estoques (1) ←→ (N) MovimentacoesEstoque
Estoques (1) ←→ (N) Reservas
```

---

## 4. Regras de Negócio

### 4.1. Regras de Produtos

#### Categorias
- Categorias podem ser ativadas/desativadas
- Produtos devem ter uma categoria
- Categorias principais: Carnes, Acompanhamentos, Bebidas, Sobremesas

#### Produtos
- Produtos podem ser vendidos por peso (kg) ou unidade
- Produtos com `preco_kilo` permitem conversão peso ↔ valor
- Produtos com `requer_retirada_local = true` seguem fluxo especial
- Produtos com `controla_estoque = false` não afetam estoque
- Produtos inativos não aparecem no PDV
- Código de barras pode ser espelhado do código interno

#### Validações
- Descrição é obrigatória
- Categoria é obrigatória
- Preço por kg é opcional (apenas para produtos por peso)

---

### 4.2. Regras de Estoque

#### Controle de Estoque
- Estoque disponível = estoque físico - estoque reservado
- Estoque disponível nunca pode ser negativo
- Estoque mínimo é configurável por produto
- Alertas automáticos quando estoque < mínimo

#### Reservas
- Reservas são criadas quando pedido é criado
- Reservas bloqueiam estoque disponível
- Confirmação de reserva deduz estoque físico
- Cancelamento de reserva libera estoque disponível
- Reservas são canceladas automaticamente se pedido for cancelado

#### Movimentações
- Todas as movimentações são registradas
- Movimentações registram estado antes e depois
- Movimentações são vinculadas a usuário
- Movimentações podem ter motivo e dados extras

#### Validações
- Não pode criar pedido com estoque insuficiente
- Não pode confirmar reserva com estoque físico insuficiente
- Não pode fazer saída maior que estoque físico

---

### 4.3. Regras de Pedidos

#### Criação de Pedidos
- Pedidos devem ter pelo menos um item
- Pedidos devem ter cliente (opcional para venda direta)
- Pedidos delivery devem ter endereço completo
- Taxa de entrega só é aplicada para delivery
- Valor total = soma dos itens + taxa de entrega

#### Status de Pedidos
- `aberto` → Pedido criado, aguardando validação
- `validado` → Pedido validado, em preparo
- `saiu_entrega` → Pedido saiu para entrega (delivery)
- `entregue` → Pedido entregue/finalizado
- `cancelado` → Pedido cancelado

#### Transições de Status
- `aberto` → `validado` (validação)
- `validado` → `saiu_entrega` (delivery) ou `entregue` (balcão)
- `saiu_entrega` → `entregue` (confirmação de entrega)
- Qualquer status → `cancelado` (cancelamento)

#### Produtos de Retirada Local
- Pedidos com produtos `requer_retirada_local = true` seguem fluxo especial
- Pedidos delivery sempre precisam de cupom de entrega
- Pedidos balcão com retirada local precisam de cupom de retirada
- Estoque só é deduzido quando pedido é marcado como entregue

#### Conversão de Tipo
- Pedidos podem ser convertidos entre balcão e delivery
- Conversão só é permitida se status permitir
- Conversão registra histórico

#### Validações
- Não pode validar pedido sem estoque suficiente
- Não pode marcar como entregue sem validação prévia
- Não pode cancelar pedido já entregue
- Não pode converter pedido cancelado ou entregue

---

### 4.4. Regras de Caixa

#### Abertura de Caixa
- Apenas um caixa pode estar aberto por vez
- Valor mínimo de abertura: R$ 50,00
- Caixa deve ser aberto antes de qualquer operação
- Caixa registra IP e usuário de abertura

#### Operações no Caixa
- Vendas são registradas como entradas
- Sangrias são registradas como saídas
- Suprimentos são registrados como entradas
- Todas as movimentações são registradas

#### Fechamento de Caixa
- Não pode fechar caixa com pedidos pendentes
- Valor esperado = valor_abertura + vendas + suprimentos - sangrias
- Tolerância de diferença: R$ 5,00
- Caixa registra IP e usuário de fechamento

#### Validações
- Não pode fazer sangria maior que saldo atual
- Não pode fechar caixa sem estar aberto
- Não pode abrir caixa se já existe um aberto

---

### 4.5. Regras de Pagamento

#### Formas de Pagamento
- `dinheiro` - Pagamento em dinheiro
- `cartao` - Pagamento com cartão
- `pix` - Pagamento via PIX

#### Cálculo de Troco
- Troco = valor_recebido - valor_total
- Troco só é calculado para pagamento em dinheiro
- Troco não pode ser negativo
- Sistema sugere cédulas e moedas para troco

#### Validações
- Valor recebido deve ser maior ou igual ao valor total
- Forma de pagamento é obrigatória para vendas diretas
- Pagamento em dinheiro requer cálculo de troco

---

### 4.6. Regras de Entregas

#### Entregadores
- Entregadores devem ter CPF único
- Entregadores devem estar ativos para receber pedidos
- Comissão padrão: 10% do valor do pedido
- Comissão é calculada sobre valor total do pedido

#### Áreas de Entrega
- Raio máximo: 5km do estabelecimento
- Taxa de entrega: R$ 5,00 (gratuita acima de R$ 30,00)
- Tempo estimado: 30-60 minutos

#### Validações
- Pedidos delivery devem ter entregador atribuído
- Entregador deve estar disponível
- Endereço deve estar dentro do raio de entrega

---

### 4.7. Regras de Documentos Fiscais

#### Emissão de Documentos
- NFCe é emitida automaticamente para vendas diretas
- NFe pode ser emitida manualmente para pedidos
- Documentos são processados de forma assíncrona (fila)
- Documentos têm histórico de status

#### Status de Documentos
- `processando` - Em processamento
- `enviado` - Enviado para SEFAZ
- `autorizado` - Autorizado pela SEFAZ
- `rejeitado` - Rejeitado pela SEFAZ
- `cancelado` - Cancelado
- `inutilizado` - Inutilizado

#### Cancelamento
- Documentos podem ser cancelados até 24h após autorização
- Cancelamento requer justificativa
- Documentos cancelados não podem ser reutilizados

#### Validações
- Pedido deve estar finalizado para emitir documento
- Dados fiscais do produto devem estar completos
- Cliente deve ter dados fiscais completos (se necessário)

---

## 5. Fluxos Principais

### 5.1. Fluxo de Vendas (PDV)

```
1. Funcionário acessa PDV
2. Cliente chega ao balcão
3. Scanner de código de barras ou seleção manual
4. Sistema valida estoque disponível
5. Produto adicionado ao carrinho
6. Cálculo automático de total
7. Seleção de forma de pagamento
8. Cálculo automático de troco (se dinheiro)
9. Confirmação de venda
10. Criação de pedido com tipo_operacao = 'venda_direta'
11. Atualização automática de estoque
12. Geração de comprovante
13. Impressão automática (se produtos de retirada local)
14. Finalização
```

**Validações Críticas**:
- Estoque disponível suficiente
- Valor recebido >= valor total
- Caixa aberto
- Produtos ativos

**Impressão Automática**:
- Se produtos com `requer_retirada_local = true`:
  - Delay de 500ms
  - Modal de impressão abre automaticamente
  - Status muda para 'entregue'
  - Estoque físico é deduzido

---

### 5.2. Fluxo de Pedidos

```
1. Criação de pedido (aberto)
2. Validação de estoque
3. Criação de reservas de estoque
4. Validação do pedido (validado)
5. Preparação do pedido
6. Impressão do cupom da cozinha (automática)
7. Se delivery:
   - Atribuição de entregador
   - Saída para entrega (saiu_entrega)
   - Confirmação de entrega (entregue)
8. Se balcão:
   - Cliente retira
   - Confirmação de entrega (entregue)
9. Confirmação de reservas (estoque físico deduzido)
10. Finalização
```

**Fluxo Especial - Produtos de Retirada Local**:
- Pedidos delivery: sempre precisam de cupom de entrega
- Pedidos balcão com retirada local: precisam de cupom de retirada
- Estoque só é deduzido quando pedido é marcado como entregue

---

### 5.3. Fluxo de Estoque

```
1. Entrada de produtos (compra)
2. Registro de movimentação (entrada)
3. Atualização de estoque físico
4. Atualização de estoque disponível
5. Verificação de estoque mínimo
6. Alerta se estoque < mínimo
7. Saída por vendas/pedidos
8. Criação de reserva (pedido criado)
9. Confirmação de reserva (pedido validado)
10. Dedução de estoque físico (pedido entregue)
11. Registro de movimentação (saída)
```

**Sistema de Reservas**:
- Reserva criada quando pedido é criado
- Reserva bloqueia estoque disponível
- Confirmação de reserva deduz estoque físico
- Cancelamento de reserva libera estoque disponível

---

### 5.4. Fluxo de Caixa

```
1. Abertura do caixa (valor inicial)
2. Registro de vendas (entradas)
3. Registro de sangrias (saídas)
4. Registro de suprimentos (entradas)
5. Validação de pedidos pendentes
6. Cálculo de saldo atual
7. Cálculo de valor esperado
8. Fechamento do caixa
9. Conferência de valores
10. Relatório de movimentações
```

**Validações**:
- Caixa deve estar aberto para operações
- Não pode fechar com pedidos pendentes
- Tolerância de diferença: R$ 5,00

---

### 5.5. Fluxo de Documentos Fiscais

```
1. Pedido finalizado
2. Criação de DocumentoFiscal (processando)
3. Job assíncrono disparado
4. Construção dos dados fiscais
5. Envio para API (FocusNFe/InvoiCy)
6. Aguardar resposta da SEFAZ
7. Atualização de status (autorizado/rejeitado)
8. Armazenamento de XML
9. Notificação ao usuário
```

**Processamento Assíncrono**:
- Jobs são processados em fila
- Retry automático em caso de falha
- Logs detalhados de cada etapa

---

## 6. Integrações Externas

### 6.1. FocusNFe

#### Configuração
- **Ambiente**: Homologação ou Produção
- **URL Homologação**: `https://homologacao.focusnfe.com.br`
- **URL Produção**: `https://api.focusnfe.com.br`
- **Autenticação**: HTTP Basic (token)
- **Configuração**: `config/focusnfe.php`

#### Funcionalidades
- Emissão de NFCe
- Emissão de NFe
- Consulta de status
- Cancelamento de documentos
- Download de XML

#### Serviços
- `FocusNFeService`: Comunicação com API
- `NFeBuilder`: Construção de dados fiscais

#### Fluxo
```
1. Pedido finalizado
2. Criação de DocumentoFiscal
3. Job EmitirNFeJob disparado
4. NFeBuilder constrói dados
5. FocusNFeService envia para API
6. Aguarda resposta
7. Atualiza status do documento
```

---

### 6.2. InvoiCy (Legado)

#### Configuração
- **Autenticação**: JWT
- **Configuração**: `config/invoicy.php`

#### Funcionalidades
- Emissão de NFe
- Webhooks para atualização de status
- Consulta de documentos

#### Serviços
- `InvoiCyService`: Comunicação com API
- `AuthenticationService`: Geração de JWT
- `NFeBuilder`: Construção de dados fiscais

#### Webhooks
- Endpoint: `/api/webhooks/invoicy`
- Recebe atualizações de status
- Atualiza DocumentoFiscal automaticamente

---

## 7. Estrutura de Código

### 7.1. Controllers Principais

#### PDVController
- `index()` - Tela principal do PDV
- `buscarProduto()` - Buscar produto por código
- `buscarPorCodigoBarras()` - Buscar por código de barras
- `calcularConversao()` - Calcular conversão peso/valor
- `verificarEstoque()` - Verificar estoque disponível
- `criarPedido()` - Criar pedido no PDV
- `confirmarVenda()` - Confirmar venda direta
- `calcularTroco()` - Calcular troco

#### PedidoController
- `index()` - Listagem de pedidos
- `create()` - Formulário de criação
- `store()` - Criar pedido
- `show()` - Detalhes do pedido
- `alterarStatus()` - Alterar status
- `cancelarPedido()` - Cancelar pedido
- `confirmarEntrega()` - Confirmar entrega
- `marcarComoPago()` - Marcar como pago
- `converterTipo()` - Converter tipo (balcão/delivery)

#### EstoqueController
- `index()` - Listagem de estoque
- `entrada()` - Registrar entrada
- `saida()` - Registrar saída
- `ajuste()` - Ajuste manual
- `reservar()` - Criar reserva
- `confirmarReserva()` - Confirmar reserva
- `cancelarReserva()` - Cancelar reserva
- `corrigirInconsistencias()` - Corrigir inconsistências

#### CaixaController
- `index()` - Tela do caixa
- `abrir()` - Abrir caixa
- `fechar()` - Fechar caixa
- `sangria()` - Registrar sangria
- `suprimento()` - Registrar suprimento
- `status()` - Status do caixa
- `relatorio()` - Relatório do caixa

#### FocusNFeController
- `index()` - Listagem de documentos
- `emitir()` - Emitir documento
- `show()` - Detalhes do documento
- `consultar()` - Consultar status
- `cancelar()` - Cancelar documento
- `testarConexao()` - Testar conexão

---

### 7.2. Services Principais

#### FocusNFeService
- `enviarNFCe()` - Enviar NFCe
- `enviarNFe()` - Enviar NFe
- `consultarNFe()` - Consultar status
- `cancelarNFe()` - Cancelar documento
- `downloadXML()` - Download de XML

#### NFeBuilder (FocusNFe)
- `buildFromPedido()` - Construir dados do pedido
- `buildEmitente()` - Dados do emitente
- `buildDestinatario()` - Dados do destinatário
- `buildItens()` - Itens do pedido
- `buildPagamento()` - Forma de pagamento
- `buildTributos()` - Tributos (IBS, CBS, etc)

#### InvoiCyService
- `emitirNFe()` - Emitir NFe
- `consultarDocumento()` - Consultar documento
- `cancelarDocumento()` - Cancelar documento

---

### 7.3. Jobs

#### EmitirNFeJob
- Processa emissão de documentos fiscais
- Chama FocusNFeService
- Atualiza status do DocumentoFiscal
- Trata erros e retries

#### ProcessarWebhookInvoiCy
- Processa webhooks do InvoiCy
- Atualiza status dos documentos
- Registra histórico

---

### 7.4. Models Principais

Todos os models seguem padrão Eloquent:
- Relacionamentos bem definidos
- Scopes para consultas comuns
- Accessors para atributos calculados
- Mutators quando necessário
- Métodos de negócio

**Exemplos**:
- `Pedido::calcularValorTotal()`
- `Estoque::atualizarDisponivel()`
- `Caixa::calcularTrocoSugerido()`
- `Produto::calcularConversao()`

---

## 8. Configurações e Ambiente

### 8.1. Variáveis de Ambiente (.env)

```env
# Aplicação
APP_NAME="Sabor & Arte"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

# Banco de Dados
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=sabor_arte
DB_USERNAME=postgres
DB_PASSWORD=

# FocusNFe
FOCUSNFE_AMBIENTE=homologacao
FOCUSNFE_TOKEN_HOMOLOGACAO=
FOCUSNFE_TOKEN_PRODUCAO=
FOCUSNFE_CNPJ_EMITENTE=
FOCUSNFE_CSC_ID=
FOCUSNFE_CSC_TOKEN=

# InvoiCy (Legado)
INVOICY_API_URL=
INVOICY_CLIENT_ID=
INVOICY_CLIENT_SECRET=
INVOICY_ENVIRONMENT=homologacao

# Queue
QUEUE_CONNECTION=database
```

### 8.2. Configurações Principais

#### config/focusnfe.php
- Configurações do FocusNFe
- URLs de ambiente
- Tokens de autenticação

#### config/invoicy.php
- Configurações do InvoiCy
- Credenciais JWT

#### config/queue.php
- Driver: database
- Processamento: `queue:work` ou scheduler

---

## 9. Sistema de Autenticação

### 9.1. Autenticação

- **Driver**: Session (Laravel Sanctum para API)
- **Middleware**: `auth`
- **Login**: Pode ser feito com `username` ou `email`
- **Senhas**: Criptografadas com bcrypt

### 9.2. Autorização

- **Admin**: Flag `is_admin` no modelo User
- **Permissões**: Verificadas nos controllers
- **Middleware**: Proteção de rotas

### 9.3. Rotas Protegidas

Todas as rotas (exceto login) requerem autenticação:
```php
Route::middleware('auth')->group(function () {
    // Rotas protegidas
});
```

---

## 10. Sistema de Filas e Jobs

### 10.1. Configuração

- **Driver**: Database
- **Processamento**: Scheduler ou `queue:work`
- **Retry**: Automático em caso de falha

### 10.2. Jobs Principais

#### EmitirNFeJob
- Processa emissão de documentos fiscais
- Retry automático
- Logs detalhados

#### ProcessarWebhookInvoiCy
- Processa webhooks
- Atualiza documentos

### 10.3. Processamento

**Opção 1: Scheduler** (configurado em `bootstrap/app.php`)
```php
$schedule->command('queue:work --stop-when-empty')
    ->everyMinute();
```

**Opção 2: Worker Manual**
```bash
php artisan queue:work
```

---

## 11. Considerações para SaaS Multitenant

### 11.1. Isolamento de Dados

#### Estratégia Recomendada: Multi-Tenancy por Tenant ID

**Abordagem**: Adicionar `tenant_id` em todas as tabelas principais

**Vantagens**:
- Isolamento completo de dados
- Fácil implementação
- Performance adequada com índices
- Escalabilidade horizontal

**Desafios**:
- Adicionar `tenant_id` em todas as queries
- Middleware para definir tenant atual
- Validação de acesso entre tenants

#### Tabelas que Precisam de Tenant ID

**Obrigatórias**:
- `users` (usuários pertencem a tenant)
- `pedidos`
- `produtos`
- `clientes`
- `entregadores`
- `estoques`
- `caixas`
- `categorias`
- `documentos_fiscais`
- `movimentacoes_caixa`
- `movimentacoes_estoques`
- `reservas`
- `item_pedidos`

**Opcionais** (podem ser compartilhados):
- `jobs` (com tenant_id no payload)
- `failed_jobs` (com tenant_id no payload)

---

### 11.2. Autenticação Multitenant

#### Estratégia

1. **Login**: Usuário faz login normalmente
2. **Tenant**: Sistema identifica tenant do usuário
3. **Sessão**: Tenant é armazenado na sessão
4. **Middleware**: Middleware define tenant para todas as queries
5. **Validação**: Validação de acesso entre tenants

#### Implementação Sugerida

```php
// Middleware
class SetTenantMiddleware
{
    public function handle($request, $next)
    {
        if (auth()->check()) {
            $tenant = auth()->user()->tenant;
            Tenant::set($tenant);
        }
        
        return $next($request);
    }
}

// Model Base
class TenantModel extends Model
{
    protected static function boot()
    {
        parent::boot();
        
        static::addGlobalScope('tenant', function ($query) {
            if (Tenant::current()) {
                $query->where('tenant_id', Tenant::current()->id);
            }
        });
    }
}
```

---

### 11.3. Modularização

#### Módulos Identificados

1. **Core** (Base)
   - Autenticação
   - Usuários
   - Tenants
   - Configurações

2. **Vendas** (PDV)
   - Produtos
   - Categorias
   - PDV
   - Vendas Diretas

3. **Pedidos**
   - Pedidos
   - Clientes
   - Entregadores
   - Status

4. **Estoque**
   - Estoque
   - Movimentações
   - Reservas
   - Alertas

5. **Financeiro**
   - Caixa
   - Movimentações
   - Relatórios

6. **Fiscal**
   - Documentos Fiscais
   - Integrações (FocusNFe, InvoiCy)
   - Tributos

7. **Relatórios**
   - Vendas
   - Estoque
   - Financeiro
   - Entregadores

#### Estrutura Modular Sugerida

```
app/
├── Core/
│   ├── Models/
│   ├── Controllers/
│   └── Services/
├── Modules/
│   ├── Vendas/
│   │   ├── Models/
│   │   ├── Controllers/
│   │   └── Services/
│   ├── Pedidos/
│   ├── Estoque/
│   ├── Financeiro/
│   ├── Fiscal/
│   └── Relatorios/
```

---

### 11.4. Configurações por Tenant

#### Configurações que Devem ser por Tenant

- **Fiscal**: CNPJ, tokens, ambiente
- **Estoque**: Unidades de medida, estoque mínimo padrão
- **Caixa**: Valor mínimo de abertura, tolerância
- **Entregas**: Raio de entrega, taxa padrão
- **Produtos**: Categorias padrão
- **Relatórios**: Períodos, formatos

#### Implementação Sugerida

```php
// Tabela: tenant_configurations
- tenant_id
- key (ex: 'fiscal.cnpj')
- value (JSON)
- type (string, number, boolean, json)
```

---

### 11.5. Integrações Multitenant

#### FocusNFe

- Cada tenant deve ter suas próprias credenciais
- Configuração por tenant em `tenant_configurations`
- Tokens e CNPJ específicos por tenant

#### InvoiCy

- Mesma abordagem do FocusNFe
- Credenciais por tenant

---

### 11.6. Filas Multitenant

#### Estratégia

- Jobs devem incluir `tenant_id` no payload
- Worker processa jobs de todos os tenants
- Logs devem identificar tenant

#### Implementação

```php
class EmitirNFeJob implements ShouldQueue
{
    public $tenantId;
    
    public function __construct($documentoId, $tenantId)
    {
        $this->documentoId = $documentoId;
        $this->tenantId = $tenantId;
    }
    
    public function handle()
    {
        Tenant::set($this->tenantId);
        // Processar...
    }
}
```

---

### 11.7. Migrações para Multitenant

#### Passos Sugeridos

1. **Criar tabela `tenants`**
   - id, nome, slug, ativo, configurações

2. **Adicionar `tenant_id` em todas as tabelas**
   - Migration para cada tabela
   - Índices compostos (tenant_id + outros campos)

3. **Atualizar Models**
   - Adicionar `tenant_id` no fillable
   - Adicionar relacionamento `belongsTo Tenant`
   - Adicionar Global Scope

4. **Middleware de Tenant**
   - Identificar tenant do usuário
   - Definir tenant atual

5. **Atualizar Controllers**
   - Validar acesso ao tenant
   - Filtrar por tenant

6. **Atualizar Services**
   - Considerar tenant em todas as operações

7. **Atualizar Jobs**
   - Incluir tenant_id no payload

---

### 11.8. Testes Multitenant

#### Estratégia

- Testes devem criar tenants de teste
- Isolar dados entre tenants
- Validar que tenants não acessam dados de outros

---

## 12. Conclusão

Esta documentação serve como base completa para o desenvolvimento da versão SaaS multitenant do sistema. Todos os aspectos do sistema atual foram documentados, incluindo:

- ✅ Arquitetura técnica completa
- ✅ Modelo de dados detalhado
- ✅ Regras de negócio
- ✅ Fluxos principais
- ✅ Integrações externas
- ✅ Estrutura de código
- ✅ Considerações para multitenancy

**Próximos Passos**:
1. Criar estrutura base multitenant
2. Implementar isolamento de dados
3. Modularizar código
4. Configurar integrações por tenant
5. Implementar testes multitenant

---

**Documentação criada em**: Janeiro 2025  
**Versão do Sistema Base**: 2.0.0  
**Próxima Revisão**: Após implementação inicial do SaaS

