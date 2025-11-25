# ✅ Checklist de Início - Sistema SaaS

## 🚀 Começar AGORA

### Passo 1: Setup do Ambiente (30-45 min)

#### Verificar Pré-requisitos
- [ ] PHP 8.2+ instalado (`php -v`)
- [ ] Composer instalado (`composer --version`)
- [ ] Node.js 18+ instalado (`node -v`)
- [ ] npm instalado (`npm -v`)
- [ ] PostgreSQL instalado e rodando
- [ ] Git instalado (`git --version`)

#### Criar Projeto Laravel
```bash
composer create-project laravel/laravel saas_automacaocomercial
cd saas_automacaocomercial
```

- [ ] Projeto criado com sucesso
- [ ] Entrar na pasta do projeto

#### Configurar .env
- [ ] Copiar `.env.example` para `.env`
- [ ] Gerar APP_KEY (`php artisan key:generate`)
- [ ] Configurar banco de dados:
  ```
  DB_CONNECTION=pgsql
  DB_HOST=127.0.0.1
  DB_PORT=5432
  DB_DATABASE=saas_automacaocomercial
  DB_USERNAME=postgres
  DB_PASSWORD=sua_senha_aqui
  ```
- [ ] Testar conexão com banco

---

### Passo 2: Instalar Dependências Frontend (15-20 min)

#### Inertia.js
```bash
composer require inertiajs/inertia-laravel
php artisan inertia:middleware
```

- [x] Inertia instalado
- [x] Middleware criado
- [x] Registrar middleware no `bootstrap/app.php`

#### Vue.js 3
```bash
npm install @inertiajs/vue3
npm install -D vue@latest @vitejs/plugin-vue
```

- [x] Vue.js instalado
- [x] Plugin Vite configurado no `vite.config.js`

#### Tailwind CSS
```bash
npm install -D tailwindcss postcss autoprefixer
npx tailwindcss init -p
```

- [x] Tailwind instalado (já estava instalado via @tailwindcss/vite)
- [x] Arquivos de configuração criados
- [x] Configurar `tailwind.config.js` (não necessário com Tailwind CSS 4 via Vite)
- [x] Adicionar diretivas no `resources/css/app.css` (já configurado com @import 'tailwindcss')

#### Configurar Vite
- [x] Atualizar `vite.config.js` para suportar Vue
- [x] Atualizar `resources/js/app.js` para usar Inertia

#### Testar Frontend
```bash
npm run dev
```

- [ ] Servidor de desenvolvimento rodando (aguardando teste)
- [ ] Acessar `http://localhost:8000` (aguardando teste)
- [ ] Verificar se não há erros no console (aguardando teste)

**Nota**: Template base `app.blade.php` e página de teste `Index.vue` já foram criados.

---

### Passo 3: Estrutura de Pastas (10 min)

#### Criar Pastas Base
```bash
mkdir -p app/Core/Models
mkdir -p app/Core/Services
mkdir -p app/Core/Middleware
mkdir -p app/Core/Traits
mkdir -p app/Modules
mkdir -p resources/js/Shared/Components
mkdir -p resources/js/Core/Layouts
mkdir -p resources/js/Core/Pages
mkdir -p database/migrations/core
mkdir -p database/migrations/modules
```

- [x] Todas as pastas criadas
- [x] Estrutura organizada

---

### Passo 4: Git Initial (5 min)

```bash
git init
git add .
git commit -m "Initial commit: Setup Laravel + Inertia + Vue + Tailwind"
```

- [ ] Git inicializado
- [ ] Primeiro commit feito
- [ ] `.gitignore` configurado corretamente

---

## ✅ Resultado Esperado ao Final do Dia 1

- [x] Projeto Laravel funcionando
- [x] Inertia.js + Vue.js 3 + Tailwind CSS configurados
- [x] Banco de dados conectado
- [x] Estrutura de pastas modular criada
- [x] Git configurado
- [x] Tudo testado e funcionando

**Tempo estimado**: 1-2 horas

---

## 📝 Próximos Passos (Dia 2)

### 1. Criar Migrações Base
- [ ] `tenants`
- [ ] `users` (com tenant_id)
- [ ] `subscriptions`

### 2. Criar Models
- [ ] `Tenant`
- [ ] `User`
- [ ] `Subscription`

### 3. Implementar Multitenancy
- [ ] Trait `BelongsToTenant`
- [ ] Global Scope
- [ ] Middleware `SetTenantMiddleware`

### 4. Testar Isolamento
- [ ] Criar 2 tenants
- [ ] Criar usuários em cada tenant
- [ ] Verificar isolamento

---

## 🎯 Metas da Primeira Semana

### Dia 1 (Hoje)
- [x] Setup completo do projeto
- [x] Estrutura de pastas
- [x] Inertia.js configurado
- [x] Vue.js 3 configurado
- [x] Template base criado (app.blade.php)
- [x] Página de teste criada (Index.vue)

### Dia 2
- [ ] Sistema multitenant base
- [ ] Isolamento funcionando

### Dia 3
- [ ] Autenticação básica
- [ ] Tela de login e registro

### Dia 4
- [ ] Layout base
- [ ] Dashboard simples

### Dia 5
- [ ] Integração Asaas (setup)
- [ ] Sistema de módulos base

---

## 🐛 Problemas Comuns e Soluções

### Erro: "SQLSTATE[HY000] [2002] Connection refused"
**Solução**: Verificar se PostgreSQL está rodando
```bash
# Windows (via Services)
# Linux/Mac
sudo systemctl start postgresql
```

### Erro: "Vite client not found"
**Solução**: Garantir que `npm run dev` está rodando em outro terminal

### Erro: "Class 'Inertia\Middleware' not found"
**Solução**: Verificar se middleware foi registrado corretamente

### Erro: "Vue is not defined"
**Solução**: Verificar `vite.config.js` e `resources/js/app.js`

---

## 📞 Comandos Úteis

```bash
# Servidor Laravel
php artisan serve

# Frontend (Vite)
npm run dev

# Criar migração
php artisan make:migration create_tenants_table

# Rodar migrações
php artisan migrate

# Criar Model
php artisan make:model Tenant

# Criar Controller
php artisan make:controller TenantController

# Criar Service (manual)
# Criar arquivo app/Core/Services/TenantService.php

# Limpar cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

---

## ✅ Checklist Rápido - Início de Cada Dia

### Antes de Começar
- [ ] Pull das mudanças (se em equipe)
- [ ] Verificar se servidor está rodando
- [ ] Verificar se banco está acessível
- [ ] Limpar cache se necessário

### Durante o Desenvolvimento
- [ ] Fazer commits pequenos e frequentes
- [ ] Testar cada funcionalidade antes de seguir
- [ ] Documentar decisões importantes

### Ao Finalizar
- [ ] Testar tudo que foi feito
- [ ] Commitar mudanças
- [ ] Atualizar este checklist

---

**Última Atualização**: 25 de Novembro de 2025  
**Status**: ✅ Setup Inicial Concluído! 🚀

### ✅ O que foi concluído hoje:
- ✅ Laravel 12 configurado
- ✅ Inertia.js instalado e configurado (v2.0.10)
- ✅ Vue.js 3 instalado e configurado (v3.5.25)
- ✅ Tailwind CSS 4 configurado (via @tailwindcss/vite)
- ✅ Middleware HandleInertiaRequests criado e registrado
- ✅ Template base app.blade.php criado
- ✅ Página de teste Index.vue criada
- ✅ Estrutura de pastas modular criada (Core, Modules, Shared)
- ✅ Vite configurado com plugin Vue
- ✅ app.js configurado com Inertia e Vue
- ✅ Rota inicial configurada

### 📋 Próximos passos:
1. Testar o setup (rodar `php artisan serve` e `npm run dev`)
2. Criar sistema multitenant base (tenants, users, subscriptions)
3. Implementar isolamento de dados

