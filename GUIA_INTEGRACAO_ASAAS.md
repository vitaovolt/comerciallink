# 💳 Guia Completo de Integração com Asaas

Este documento fornece um guia passo a passo para integrar o sistema com a API do Asaas para gerenciamento de assinaturas recorrentes.

---

## 📋 Índice

1. [Visão Geral](#visão-geral)
2. [Pré-requisitos](#pré-requisitos)
3. [Configuração Inicial](#configuração-inicial)
4. [Estrutura da API Asaas](#estrutura-da-api-asaas)
5. [Implementação Passo a Passo](#implementação-passo-a-passo)
6. [Webhooks](#webhooks)
7. [Testes](#testes)
8. [Troubleshooting](#troubleshooting)

---

## 🎯 Visão Geral

O Asaas é uma plataforma de pagamentos que oferece:
- **Assinaturas Recorrentes** - Para planos mensais/anuais
- **Trial Gratuito** - Período de teste antes de cobrar
- **Webhooks** - Notificações em tempo real de eventos
- **API REST** - Integração completa via HTTP

### O que vamos implementar:

1. ✅ Criar Customer no Asaas quando tenant se registra
2. ✅ Criar Subscription com trial de 14 dias
3. ✅ Receber webhooks de pagamento
4. ✅ Atualizar status da assinatura automaticamente
5. ✅ Bloquear acesso quando assinatura expira

---

## 📝 Pré-requisitos

### 1. Criar Conta no Asaas

1. Acesse: https://www.asaas.com/
2. Crie uma conta (pode ser conta de teste/sandbox)
3. Acesse o painel administrativo

### 2. Obter API Key

1. No painel do Asaas, vá em **Configurações** → **Integrações** → **API**
2. Gere uma nova chave de API
3. **IMPORTANTE**: Existem duas chaves:
   - **Sandbox/Teste**: Para desenvolvimento
   - **Produção**: Para ambiente real

### 3. Ambiente de Teste (Sandbox)

- URL Base: `https://sandbox.asaas.com/api/v3`
- Use a API Key do ambiente sandbox
- Permite testar sem cobranças reais

### 4. Ambiente de Produção

- URL Base: `https://api.asaas.com/v3`
- Use a API Key de produção
- Cobranças reais serão processadas

---

## ⚙️ Configuração Inicial

### 1. Adicionar Variáveis de Ambiente

Adicione no arquivo `.env`:

```env
# Asaas Configuration
ASAAS_ENVIRONMENT=sandbox
ASAAS_API_KEY=seu_token_aqui
ASAAS_API_URL=https://sandbox.asaas.com/api/v3

# Para produção, use:
# ASAAS_ENVIRONMENT=production
# ASAAS_API_KEY=seu_token_producao
# ASAAS_API_URL=https://api.asaas.com/v3
```

### 2. Criar Arquivo de Configuração

Crie `config/asaas.php`:

```php
<?php

return [
    'environment' => env('ASAAS_ENVIRONMENT', 'sandbox'),
    'api_key' => env('ASAAS_API_KEY'),
    'api_url' => env('ASAAS_API_URL', 'https://sandbox.asaas.com/api/v3'),
];
```

---

## 🔌 Estrutura da API Asaas

### Endpoints Principais

#### 1. **Customers** (Clientes)
- `POST /customers` - Criar cliente
- `GET /customers/:id` - Consultar cliente
- `PUT /customers/:id` - Atualizar cliente
- `DELETE /customers/:id` - Deletar cliente

#### 2. **Subscriptions** (Assinaturas)
- `POST /subscriptions` - Criar assinatura
- `GET /subscriptions/:id` - Consultar assinatura
- `PUT /subscriptions/:id` - Atualizar assinatura
- `DELETE /subscriptions/:id` - Cancelar assinatura

#### 3. **Payments** (Pagamentos)
- `GET /payments` - Listar pagamentos
- `GET /payments/:id` - Consultar pagamento

### Autenticação

Todas as requisições devem incluir o header:
```
access_token: seu_token_aqui
```

Ou via query parameter:
```
?access_token=seu_token_aqui
```

**Recomendação**: Use header para segurança.

---

## 🚀 Implementação Passo a Passo

### Passo 1: Criar Service AsaasService

Crie `app/Core/Services/AsaasService.php`:

```php
<?php

namespace App\Core\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AsaasService
{
    protected string $apiUrl;
    protected string $apiKey;

    public function __construct()
    {
        $this->apiUrl = config('asaas.api_url');
        $this->apiKey = config('asaas.api_key');
    }

    /**
     * Faz uma requisição HTTP para a API do Asaas
     */
    protected function request(string $method, string $endpoint, array $data = []): array
    {
        $url = rtrim($this->apiUrl, '/') . '/' . ltrim($endpoint, '/');
        
        $response = Http::withHeaders([
            'access_token' => $this->apiKey,
            'Content-Type' => 'application/json',
        ])->{strtolower($method)}($url, $data);

        if (!$response->successful()) {
            Log::error('Asaas API Error', [
                'method' => $method,
                'endpoint' => $endpoint,
                'status' => $response->status(),
                'response' => $response->json(),
            ]);

            throw new \Exception('Erro ao comunicar com Asaas: ' . $response->body());
        }

        return $response->json();
    }

    /**
     * Criar um customer no Asaas
     * 
     * @param array $data Dados do customer
     * @return array Resposta da API
     */
    public function createCustomer(array $data): array
    {
        $required = ['name', 'email', 'cpfCnpj'];
        foreach ($required as $field) {
            if (!isset($data[$field])) {
                throw new \Exception("Campo obrigatório faltando: {$field}");
            }
        }

        return $this->request('POST', '/customers', $data);
    }

    /**
     * Consultar um customer no Asaas
     */
    public function getCustomer(string $customerId): array
    {
        return $this->request('GET', "/customers/{$customerId}");
    }

    /**
     * Atualizar um customer no Asaas
     */
    public function updateCustomer(string $customerId, array $data): array
    {
        return $this->request('PUT', "/customers/{$customerId}", $data);
    }

    /**
     * Criar uma subscription no Asaas
     * 
     * @param array $data Dados da subscription
     * @return array Resposta da API
     */
    public function createSubscription(array $data): array
    {
        $required = ['customer', 'billingType', 'value', 'nextDueDate'];
        foreach ($required as $field) {
            if (!isset($data[$field])) {
                throw new \Exception("Campo obrigatório faltando: {$field}");
            }
        }

        return $this->request('POST', '/subscriptions', $data);
    }

    /**
     * Consultar uma subscription no Asaas
     */
    public function getSubscription(string $subscriptionId): array
    {
        return $this->request('GET', "/subscriptions/{$subscriptionId}");
    }

    /**
     * Atualizar uma subscription no Asaas
     */
    public function updateSubscription(string $subscriptionId, array $data): array
    {
        return $this->request('PUT', "/subscriptions/{$subscriptionId}", $data);
    }

    /**
     * Cancelar uma subscription no Asaas
     */
    public function cancelSubscription(string $subscriptionId): array
    {
        return $this->request('DELETE', "/subscriptions/{$subscriptionId}");
    }

    /**
     * Consultar pagamentos de uma subscription
     */
    public function getSubscriptionPayments(string $subscriptionId): array
    {
        return $this->request('GET', "/subscriptions/{$subscriptionId}/payments");
    }
}
```

### Passo 2: Criar Service SubscriptionService

Crie `app/Core/Services/SubscriptionService.php`:

```php
<?php

namespace App\Core\Services;

use App\Core\Models\Subscription;
use App\Core\Models\Tenant;
use Carbon\Carbon;

class SubscriptionService
{
    protected AsaasService $asaasService;

    public function __construct(AsaasService $asaasService)
    {
        $this->asaasService = $asaasService;
    }

    /**
     * Criar assinatura para um tenant (com trial)
     */
    public function createSubscriptionForTenant(Tenant $tenant, array $planData): Subscription
    {
        // 1. Criar customer no Asaas
        $customerData = [
            'name' => $tenant->name,
            'email' => $tenant->users()->first()->email ?? '',
            'cpfCnpj' => $planData['cpf_cnpj'] ?? '',
            'phone' => $planData['phone'] ?? '',
            'postalCode' => $planData['postal_code'] ?? '',
            'address' => $planData['address'] ?? '',
            'addressNumber' => $planData['address_number'] ?? '',
            'complement' => $planData['complement'] ?? '',
            'province' => $planData['province'] ?? '',
            'city' => $planData['city'] ?? '',
            'state' => $planData['state'] ?? '',
        ];

        $asaasCustomer = $this->asaasService->createCustomer($customerData);

        // 2. Criar subscription no Asaas com trial
        $trialDays = $planData['trial_days'] ?? 14;
        $subscriptionData = [
            'customer' => $asaasCustomer['id'],
            'billingType' => $planData['billing_type'] ?? 'CREDIT_CARD', // CREDIT_CARD, PIX, BOLETO
            'value' => $planData['value'] ?? 0,
            'nextDueDate' => Carbon::now()->addDays($trialDays)->format('Y-m-d'),
            'cycle' => $planData['cycle'] ?? 'MONTHLY', // MONTHLY, YEARLY
            'description' => $planData['description'] ?? "Assinatura {$tenant->name}",
        ];

        $asaasSubscription = $this->asaasService->createSubscription($subscriptionData);

        // 3. Salvar no banco de dados
        $subscription = Subscription::create([
            'tenant_id' => $tenant->id,
            'asaas_customer_id' => $asaasCustomer['id'],
            'asaas_subscription_id' => $asaasSubscription['id'],
            'plan' => $planData['plan'] ?? 'basic',
            'status' => 'trial',
            'trial_ends_at' => Carbon::now()->addDays($trialDays),
            'expires_at' => null, // Será preenchido quando trial acabar
        ]);

        return $subscription;
    }

    /**
     * Verificar status da assinatura no Asaas e atualizar localmente
     */
    public function syncSubscriptionStatus(Subscription $subscription): Subscription
    {
        try {
            $asaasSubscription = $this->asaasService->getSubscription(
                $subscription->asaas_subscription_id
            );

            // Mapear status do Asaas para nosso sistema
            $statusMap = [
                'ACTIVE' => 'active',
                'INACTIVE' => 'inactive',
                'EXPIRED' => 'expired',
                'CANCELLED' => 'cancelled',
            ];

            $newStatus = $statusMap[$asaasSubscription['status']] ?? 'unknown';

            $subscription->update([
                'status' => $newStatus,
                'expires_at' => isset($asaasSubscription['nextDueDate']) 
                    ? Carbon::parse($asaasSubscription['nextDueDate']) 
                    : null,
            ]);

            return $subscription->fresh();
        } catch (\Exception $e) {
            \Log::error('Erro ao sincronizar subscription', [
                'subscription_id' => $subscription->id,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Verificar se tenant tem assinatura ativa ou trial válido
     */
    public function isTenantActive(Tenant $tenant): bool
    {
        $subscription = $tenant->subscriptions()
            ->whereIn('status', ['trial', 'active'])
            ->latest()
            ->first();

        if (!$subscription) {
            return false;
        }

        // Se está em trial, verificar se não expirou
        if ($subscription->status === 'trial') {
            return $subscription->trial_ends_at && $subscription->trial_ends_at->isFuture();
        }

        // Se está ativa, verificar se não expirou
        if ($subscription->status === 'active') {
            return !$subscription->expires_at || $subscription->expires_at->isFuture();
        }

        return false;
    }
}
```

### Passo 3: Atualizar AuthController para Criar Assinatura

No método `register()` do `AuthController`, adicione após criar o tenant:

```php
use App\Core\Services\SubscriptionService;

// ... no método register() ...

// Criar subscription com trial
$subscriptionService = app(SubscriptionService::class);
$subscriptionService->createSubscriptionForTenant($tenant, [
    'plan' => 'basic',
    'trial_days' => 14,
    'value' => 0, // Valor durante trial
    'billing_type' => 'CREDIT_CARD',
    'cycle' => 'MONTHLY',
]);
```

---

## 🔔 Webhooks

### Configurar Webhook no Asaas

1. No painel do Asaas, vá em **Configurações** → **Webhooks**
2. Adicione a URL: `https://seudominio.com/api/webhooks/asaas`
3. Selecione os eventos:
   - `PAYMENT_CREATED`
   - `PAYMENT_CONFIRMED`
   - `PAYMENT_RECEIVED`
   - `PAYMENT_REFUSED`
   - `SUBSCRIPTION_DELETED`

### Criar Controller de Webhook

Crie `app/Http/Controllers/AsaasWebhookController.php`:

```php
<?php

namespace App\Http\Controllers;

use App\Core\Models\Subscription;
use App\Core\Services\SubscriptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AsaasWebhookController extends Controller
{
    protected SubscriptionService $subscriptionService;

    public function __construct(SubscriptionService $subscriptionService)
    {
        $this->subscriptionService = $subscriptionService;
    }

    /**
     * Processar webhook do Asaas
     */
    public function handle(Request $request)
    {
        $event = $request->input('event');
        $data = $request->input('payment') ?? $request->input('subscription');

        Log::info('Asaas Webhook Received', [
            'event' => $event,
            'data' => $data,
        ]);

        switch ($event) {
            case 'PAYMENT_CREATED':
                $this->handlePaymentCreated($data);
                break;

            case 'PAYMENT_CONFIRMED':
            case 'PAYMENT_RECEIVED':
                $this->handlePaymentConfirmed($data);
                break;

            case 'PAYMENT_REFUSED':
                $this->handlePaymentRefused($data);
                break;

            case 'SUBSCRIPTION_DELETED':
                $this->handleSubscriptionDeleted($data);
                break;

            default:
                Log::warning('Evento desconhecido do Asaas', ['event' => $event]);
        }

        return response()->json(['success' => true]);
    }

    protected function handlePaymentCreated(array $data)
    {
        // Pagamento criado, aguardando confirmação
        Log::info('Payment Created', $data);
    }

    protected function handlePaymentConfirmed(array $data)
    {
        // Pagamento confirmado - ativar assinatura
        $subscription = Subscription::where('asaas_subscription_id', $data['subscription'] ?? null)
            ->first();

        if ($subscription) {
            $subscription->update(['status' => 'active']);
            $this->subscriptionService->syncSubscriptionStatus($subscription);
        }
    }

    protected function handlePaymentRefused(array $data)
    {
        // Pagamento recusado - notificar tenant
        Log::warning('Payment Refused', $data);
    }

    protected function handleSubscriptionDeleted(array $data)
    {
        // Assinatura cancelada
        $subscription = Subscription::where('asaas_subscription_id', $data['id'] ?? null)
            ->first();

        if ($subscription) {
            $subscription->update(['status' => 'cancelled']);
        }
    }
}
```

### Adicionar Rota de Webhook

Em `routes/web.php` ou criar `routes/api.php`:

```php
Route::post('/webhooks/asaas', [AsaasWebhookController::class, 'handle'])
    ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
```

---

## 🧪 Testes

### Testar Criação de Customer

```php
use App\Core\Services\AsaasService;

$asaas = new AsaasService();
$customer = $asaas->createCustomer([
    'name' => 'Empresa Teste',
    'email' => 'teste@empresa.com',
    'cpfCnpj' => '12345678900',
]);
```

### Testar Criação de Subscription

```php
$subscription = $asaas->createSubscription([
    'customer' => $customer['id'],
    'billingType' => 'CREDIT_CARD',
    'value' => 99.90,
    'nextDueDate' => '2025-12-26',
    'cycle' => 'MONTHLY',
]);
```

### Testar Webhook Localmente

Use **ngrok** para expor sua aplicação local:

```bash
ngrok http 8000
```

Use a URL do ngrok no webhook do Asaas.

---

## 🐛 Troubleshooting

### Erro: "Invalid API Key"
- Verifique se a chave está correta no `.env`
- Verifique se está usando a chave do ambiente correto (sandbox/produção)

### Erro: "Customer not found"
- Verifique se o customer foi criado antes da subscription
- Verifique se o ID do customer está correto

### Webhook não está chegando
- Verifique se a URL está acessível publicamente
- Verifique logs do Laravel
- Use ngrok para testes locais

### Status não atualiza
- Verifique se o webhook está configurado corretamente
- Verifique logs para erros
- Execute sincronização manual: `SubscriptionService::syncSubscriptionStatus()`

---

## 📚 Recursos Adicionais

- **Documentação Oficial**: https://docs.asaas.com/
- **Postman Collection**: https://www.postman.com/asaasdev/asaas/api/
- **Status da API**: https://status.asaas.com/

---

## ✅ Checklist de Implementação

- [ ] Criar conta no Asaas (sandbox)
- [ ] Obter API Key
- [ ] Configurar variáveis de ambiente
- [ ] Criar `config/asaas.php`
- [ ] Criar `AsaasService`
- [ ] Criar `SubscriptionService`
- [ ] Atualizar `AuthController` para criar assinatura
- [ ] Criar `AsaasWebhookController`
- [ ] Configurar rota de webhook
- [ ] Configurar webhook no painel Asaas
- [ ] Testar criação de customer
- [ ] Testar criação de subscription
- [ ] Testar webhooks (com ngrok)
- [ ] Criar middleware `CheckSubscription`
- [ ] Implementar bloqueio de acesso quando expirado

---

**Última Atualização**: 26 de Novembro de 2025  
**Status**: Guia de Implementação Completo

