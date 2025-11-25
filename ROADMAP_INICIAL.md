# 🗺️ Roadmap Inicial - Sistema SaaS de Automação Comercial

## 🎯 Objetivo
Este documento contém o roadmap visual e checklist detalhado para os **próximos passos imediatos**.

---

## 📅 Cronograma Sugerido (Primeiras 4 Semanas)

### SEMANA 1: Setup e Fundação
**Objetivo**: Ter o projeto base funcionando com multitenancy

#### Dia 1-2: Setup do Projeto
- [ ] Criar projeto Laravel 12 (`composer create-project laravel/laravel saas_automacaocomercial`)
- [ ] Configurar `.env` (PostgreSQL, APP_NAME, etc)
- [ ] Instalar dependências frontend (`npm install`)
- [ ] Configurar Inertia.js
  ```bash
  composer require inertiajs/inertia-laravel
  php artisan inertia:middleware
  npm install @inertiajs/vue3
  ```
- [ ] Configurar Vue.js 3 + Tailwind CSS
  ```bash
  npm install -D vue@latest @vitejs/plugin-vue
  npm install -D tailwindcss postcss autoprefixer
  npx tailwindcss init -p
  ```
- [ ] Testar se tudo está funcionando
- [ ] Configurar Git (`git init`, `.gitignore`)
- [ ] Commit inicial

#### Dia 3-4: Sistema Multitenant Base
- [ ] Criar migração `tenants`
  - id, name, slug, active, trial_ends_at, created_at, updated_at
- [ ] Criar migração `users` (com tenant_id)
  - id, tenant_id, name, email, username, password, is_admin, created_at, updated_at
- [ ] Criar migração `subscriptions`
  - id, tenant_id, asaas_customer_id, asaas_subscription_id, plan, status, trial_ends_at, expires_at, created_at, updated_at
- [ ] Criar Model `Tenant` com relacionamentos
- [ ] Criar Model `User` com relacionamento com Tenant
- [ ] Criar Model `Subscription`
- [ ] Criar Trait `BelongsToTenant`
- [ ] Criar Global Scope para isolamento automático
- [ ] Criar Middleware `SetTenantMiddleware`
- [ ] Registrar middleware no `bootstrap/app.php`
- [ ] Testar isolamento (criar 2 tenants e verificar isolamento)

#### Dia 5: Estrutura de Módulos
- [ ] Criar migração `modules`
  - id, name, slug, description, icon, order, active, created_at, updated_at
- [ ] Criar migração `tenant_modules`
  - id, tenant_id, module_id, active, expires_at, created_at, updated_at
- [ ] Criar Model `Module`
- [ ] Criar Model `TenantModule`
- [ ] Criar Service Provider para módulos
- [ ] Criar Middleware `CheckModuleAccess`
- [ ] Criar seeder com módulos básicos
- [ ] Testar sistema de módulos

---

### SEMANA 2: Autenticação e Core

#### Dia 1-2: Autenticação Básica
- [ ] Instalar Laravel Breeze ou criar autenticação manual
- [ ] Criar tela de Login (`resources/js/Pages/Auth/Login.vue`)
- [ ] Criar tela de Registro (`resources/js/Pages/Auth/Register.vue`)
  - Formulário com dados do tenant (nome, slug, etc)
  - Dados do usuário admin
- [ ] Criar Controller de Autenticação
- [ ] Criar Service de Registro (cria tenant + user + trial)
- [ ] Testar fluxo completo de registro
- [ ] Testar login com tenant

#### Dia 3: Layout Base
- [ ] Criar Layout Principal (`resources/js/Layouts/Authenticated.vue`)
  - Sidebar com menu dinâmico
  - Header com usuário e tenant
  - Main content area
  - Footer
- [ ] Criar componente Sidebar
  - Menu baseado em módulos ativos do tenant
  - Ícones e links
- [ ] Criar componente Header
  - Logo/Nome do sistema
  - Notificações (futuro)
  - Menu do usuário (logout, perfil)
- [ ] Testar layout responsivo

#### Dia 4: Dashboard Básico
- [ ] Criar página Dashboard (`resources/js/Pages/Dashboard/Index.vue`)
- [ ] Tela simples com mensagem de boas-vindas
- [ ] Mostrar informações básicas do tenant
- [ ] Mostrar status do trial/assinatura
- [ ] Testar navegação

#### Dia 5: Sistema de Permissões Base
- [ ] Criar migração `roles`
  - id, tenant_id, name, slug, created_at, updated_at
- [ ] Criar migração `permissions`
  - id, module_id, name, slug, description, created_at, updated_at
- [ ] Criar migração `role_permissions`
  - role_id, permission_id
- [ ] Criar migração `user_roles`
  - user_id, role_id
- [ ] Criar Models (Role, Permission, etc)
- [ ] Criar Gate/Policy base
- [ ] Criar middleware de permissão
- [ ] Testar sistema de permissões

---

### SEMANA 3: Integração Asaas

#### Dia 1-2: Setup Asaas
- [ ] Criar conta no Asaas (sandbox para testes)
- [ ] Obter API Key do Asaas
- [ ] Instalar SDK Asaas ou criar cliente HTTP
- [ ] Criar Service `AsaasService`
  - Criar customer
  - Criar subscription
  - Consultar subscription
  - Cancelar subscription
- [ ] Configurar variáveis de ambiente
- [ ] Testar comunicação com Asaas

#### Dia 3: Gestão de Assinaturas
- [ ] Atualizar Service de Registro
  - Criar customer no Asaas
  - Criar subscription (com trial)
  - Salvar dados no banco
- [ ] Criar Service `SubscriptionService`
  - Verificar status
  - Atualizar status
  - Renovar/atualizar módulos
- [ ] Criar Job para verificar assinaturas expiradas
- [ ] Testar criação de assinatura

#### Dia 4: Webhooks Asaas
- [ ] Criar rota `/api/webhooks/asaas`
- [ ] Criar Controller para webhooks
- [ ] Criar Job `ProcessAsaasWebhook`
- [ ] Implementar handlers:
  - `payment.created` - Pagamento criado
  - `payment.confirmed` - Pagamento confirmado
  - `payment.refused` - Pagamento recusado
  - `subscription.deleted` - Assinatura cancelada
- [ ] Testar webhooks (usar ngrok ou similar)

#### Dia 5: Sistema de Trial e Verificações
- [ ] Criar middleware `CheckSubscription`
  - Verifica se trial está ativo ou assinatura paga
  - Bloqueia acesso se expirado
- [ ] Criar Service para verificar módulos do plano
- [ ] Atualizar middleware `CheckModuleAccess`
  - Verifica se módulo está no plano
  - Verifica se não expirou
- [ ] Criar notificações de expiração de trial
- [ ] Testar fluxo completo de trial

---

### SEMANA 4: Primeiro Módulo - Cadastros (Clientes)

#### Dia 1: Backend - Clientes
- [ ] Criar migração `clientes` (com tenant_id)
  - id, tenant_id, nome, telefone, email, cpf, endereco, numero, bairro, cidade, estado, cep, complemento, observacoes, ativo, created_at, updated_at, deleted_at
- [ ] Criar Model `Cliente`
  - Fillable, casts, relationships, soft deletes
  - Scope para tenant
- [ ] Criar Service `ClienteService`
  - list(), create(), update(), delete(), find()
- [ ] Criar Controller `ClienteController`
  - index(), store(), update(), destroy(), show()
- [ ] Criar Request `StoreClienteRequest` (validações)
- [ ] Criar Request `UpdateClienteRequest`
- [ ] Criar rotas (resource)
- [ ] Testar endpoints (Postman/Insomnia)

#### Dia 2: Frontend - Listagem de Clientes
- [ ] Criar componente DataTable reutilizável
  - Paginação
  - Busca
  - Ordenação
  - Ações (editar, excluir)
- [ ] Criar página `Clientes/Index.vue`
  - Usar DataTable
  - Botão "Novo Cliente"
  - Filtros (se necessário)
- [ ] Criar link no menu (Cadastros > Clientes)
- [ ] Testar tela completa

#### Dia 3: Frontend - Formulário de Clientes
- [ ] Criar componente Modal reutilizável
- [ ] Criar componente FormInput reutilizável
- [ ] Criar página `Clientes/Create.vue` ou modal
  - Formulário completo
  - Validações client-side
  - Submit com feedback
- [ ] Criar página `Clientes/Edit.vue` ou modal
  - Carregar dados existentes
  - Formulário de edição
- [ ] Integrar com backend
- [ ] Testar CRUD completo

#### Dia 4: Frontend - Visualização e Melhorias
- [ ] Criar página `Clientes/Show.vue`
  - Detalhes do cliente
  - Histórico (futuro)
- [ ] Adicionar confirmação de exclusão
- [ ] Adicionar toast notifications
- [ ] Melhorar UX (loading states, erros)
- [ ] Testar responsividade

#### Dia 5: Testes e Refinamento
- [ ] Testar isolamento multitenant (criar cliente em 2 tenants diferentes)
- [ ] Testar permissões (se implementado)
- [ ] Corrigir bugs encontrados
- [ ] Refinar componentes reutilizáveis
- [ ] Documentar (comentários, README do módulo)

---

## ✅ Checklist de Início Rápido

### Pré-requisitos
- [ ] PHP 8.2+ instalado
- [ ] Composer instalado
- [ ] Node.js 18+ e npm instalados
- [ ] PostgreSQL instalado e rodando
- [ ] Conta no Asaas criada (sandbox)
- [ ] Editor de código configurado (VS Code recomendado)
- [ ] Git instalado

### Comandos Iniciais

```bash
# 1. Criar projeto Laravel
composer create-project laravel/laravel saas_automacaocomercial
cd saas_automacaocomercial

# 2. Configurar .env
cp .env.example .env
php artisan key:generate

# 3. Configurar banco de dados no .env
# DB_CONNECTION=pgsql
# DB_HOST=127.0.0.1
# DB_PORT=5432
# DB_DATABASE=saas_automacaocomercial
# DB_USERNAME=postgres
# DB_PASSWORD=sua_senha

# 4. Instalar Inertia.js
composer require inertiajs/inertia-laravel
php artisan inertia:middleware

# 5. Instalar dependências frontend
npm install @inertiajs/vue3
npm install -D vue@latest @vitejs/plugin-vue
npm install -D tailwindcss postcss autoprefixer
npx tailwindcss init -p

# 6. Rodar migrações
php artisan migrate

# 7. Iniciar servidor de desenvolvimento
php artisan serve  # Backend
npm run dev        # Frontend (outro terminal)

# 8. Configurar Git
git init
git add .
git commit -m "Initial commit"
```

---

## 🎯 Prioridades para Começar AGORA

### 1. Setup Básico (Hoje)
1. Criar projeto Laravel
2. Configurar Inertia + Vue + Tailwind
3. Testar se tudo funciona
4. Commit inicial

### 2. Multitenant Base (Amanhã)
1. Criar tabelas: tenants, users, subscriptions
2. Implementar isolamento básico
3. Testar com 2 tenants

### 3. Autenticação (Dia 3)
1. Tela de login
2. Tela de registro
3. Fluxo completo

### 4. Dashboard (Dia 4)
1. Layout base
2. Dashboard simples
3. Menu dinâmico

### 5. Integração Asaas (Semana 2)
1. Setup Asaas
2. Webhooks
3. Sistema de trial

### 6. Primeiro Módulo (Semana 3)
1. Módulo de Clientes (completo)
2. Refinar componentes
3. Documentar padrões

---

## 📝 Decisões Importantes a Tomar

### 1. Autenticação
- [ ] Usar Breeze? Ou criar do zero?
- [ ] Como será o fluxo de registro? (tenant + admin juntos?)

### 2. Frontend
- [ ] Qual biblioteca de componentes usar? (Headless UI, PrimeVue, Vuetify?)
- [ ] Padrão de formulários? (vee-validate, formkit?)

### 3. Asaas
- [ ] Qual SDK usar? (oficial, não oficial, criar cliente próprio?)
- [ ] Como tratar erros de pagamento?

### 4. Módulos
- [ ] Como será a ativação/desativação? (via admin, automático no plano?)
- [ ] Como será a gestão de planos? (interface admin, hardcoded?)

---

## 🔄 Fluxo de Desenvolvimento Recomendado

Para cada funcionalidade:

1. **Planejar** (15 min)
   - Entender requisito
   - Definir estrutura de dados
   - Pensar em componentes reutilizáveis

2. **Backend** (1-2h)
   - Migração
   - Model
   - Service
   - Controller
   - Testar (Postman)

3. **Frontend** (2-3h)
   - Componentes necessários
   - Página
   - Integração com backend
   - Validações

4. **Testar** (30 min)
   - Isolamento multitenant
   - Permissões
   - Fluxo completo
   - Responsividade

5. **Refinar** (30 min)
   - UX/UI
   - Loading states
   - Error handling
   - Performance

**Total estimado**: 4-6 horas por funcionalidade completa

---

## 📚 Recursos Úteis

### Documentação
- [Laravel 12 Docs](https://laravel.com/docs/12.x)
- [Inertia.js Docs](https://inertiajs.com/)
- [Vue.js 3 Docs](https://vuejs.org/)
- [Tailwind CSS Docs](https://tailwindcss.com/)
- [Asaas API Docs](https://docs.asaas.com/)

### Ferramentas
- [Postman](https://www.postman.com/) - Testar APIs
- [TablePlus](https://tableplus.com/) - Gerenciar PostgreSQL
- [ngrok](https://ngrok.com/) - Testar webhooks localmente

---

**Criado em**: Janeiro 2025  
**Próxima Revisão**: Após conclusão da Semana 1

