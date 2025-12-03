# 🎯 Próximos Passos - Teste de Webhook

## ✅ Status Atual

Você recebeu com sucesso o webhook `PAYMENT_CREATED` do Asaas! Isso significa que:
- ✅ Webhook está configurado corretamente
- ✅ Rota está acessível
- ✅ Controller está recebendo os dados
- ✅ Logs estão sendo registrados

---

## 📋 Análise do Webhook Recebido

**Evento**: `PAYMENT_CREATED`  
**Payment ID**: `pay_xjgp7mm5ol4pvtl1`  
**Customer ID**: `cus_000007253997`  
**Subscription**: `null` (não é pagamento de assinatura)

**Observação**: Este payment não está associado a uma subscription. Isso pode ser:
- Um pagamento avulso/teste
- Um pagamento criado manualmente no painel do Asaas
- Um pagamento que não faz parte de uma assinatura recorrente

---

## 🧪 Próximos Passos para Testar

### 1. Verificar Subscriptions no Banco

Execute no terminal:
```bash
php artisan tinker
```

Depois execute:
```php
// Ver todas as subscriptions
\App\Core\Models\Subscription::with('tenant')->get();

// Verificar se há subscription com asaas_subscription_id
\App\Core\Models\Subscription::whereNotNull('asaas_subscription_id')->get();
```

### 2. Testar Evento PAYMENT_CONFIRMED

O evento mais importante é `PAYMENT_CONFIRMED`, que ativa a assinatura.

**Opções para testar:**

#### Opção A: Criar Pagamento de Teste no Asaas
1. Acesse o painel do Asaas
2. Vá em **Cobranças** → **Nova Cobrança**
3. Crie uma cobrança de teste
4. Quando o pagamento for confirmado, o webhook `PAYMENT_CONFIRMED` será disparado

#### Opção B: Usar Subscription Real
1. Registre um novo tenant no sistema
2. Isso criará automaticamente uma subscription no Asaas
3. Quando houver um pagamento confirmado dessa subscription, o webhook será disparado

### 3. Monitorar Logs em Tempo Real

Em um terminal, execute:
```bash
# Linux/Mac
tail -f storage/logs/laravel.log

# Windows PowerShell
Get-Content storage/logs/laravel.log -Wait
```

Isso permitirá ver os webhooks chegando em tempo real.

### 4. Testar Todos os Eventos

No painel do Asaas, você pode:
- **Criar pagamento** → Dispara `PAYMENT_CREATED`
- **Confirmar pagamento** → Dispara `PAYMENT_CONFIRMED`
- **Recusar pagamento** → Dispara `PAYMENT_REFUSED`
- **Cancelar assinatura** → Dispara `SUBSCRIPTION_DELETED`

---

## 🔍 O que Verificar nos Logs

### Quando PAYMENT_CONFIRMED chegar, você deve ver:

```
[INFO] Asaas Webhook Received {"event":"PAYMENT_CONFIRMED",...}
[INFO] Payment confirmed - Subscription ativada {"subscription_id":1,...}
```

### Se subscription não for encontrada:

```
[WARNING] Subscription não encontrada para payment confirmed
```

Isso significa que o `asaas_subscription_id` do payment não corresponde a nenhuma subscription no banco.

---

## 🎯 Teste Completo Recomendado

### Passo 1: Registrar Novo Tenant
1. Acesse `/register`
2. Preencha os dados
3. Isso criará:
   - Tenant
   - User
   - Customer no Asaas
   - Subscription no Asaas (trial)
   - Subscription local

### Passo 2: Verificar Subscription Criada
```bash
php artisan tinker
```

```php
$subscription = \App\Core\Models\Subscription::latest()->first();
echo "Asaas Subscription ID: " . $subscription->asaas_subscription_id . "\n";
echo "Status: " . $subscription->status . "\n";
```

### Passo 3: Criar Pagamento no Asaas
1. No painel do Asaas, vá em **Assinaturas**
2. Encontre a subscription criada
3. Crie um pagamento de teste
4. Confirme o pagamento

### Passo 4: Verificar Webhook
- Verifique os logs para ver `PAYMENT_CONFIRMED`
- Verifique se a subscription foi atualizada para `active`

---

## 🐛 Troubleshooting

### Problema: Payment não tem subscription_id

**Causa**: O payment não está associado a uma subscription no Asaas.

**Solução**: 
- Certifique-se de criar o payment através de uma subscription
- Ou crie uma subscription primeiro e depois o payment

### Problema: Subscription não encontrada no banco

**Causa**: O `asaas_subscription_id` do payment não corresponde a nenhuma subscription local.

**Solução**:
- Verifique se a subscription foi criada corretamente no registro
- Verifique se o `asaas_subscription_id` está salvo no banco
- Compare o ID do Asaas com o que está no banco

### Problema: Status não atualiza

**Causa**: Webhook não está processando corretamente.

**Solução**:
- Verifique os logs para erros
- Verifique se o handler está sendo chamado
- Teste manualmente: `SubscriptionService::syncSubscriptionStatus()`

---

## ✅ Checklist de Testes

- [x] Webhook recebido (`PAYMENT_CREATED`)
- [ ] Verificar subscriptions no banco
- [ ] Testar `PAYMENT_CONFIRMED` (mais importante)
- [ ] Verificar atualização de status
- [ ] Testar `PAYMENT_REFUSED`
- [ ] Testar `SUBSCRIPTION_DELETED`
- [ ] Verificar logs de todos os eventos

---

## 📝 Comandos Úteis

### Ver todas as subscriptions:
```bash
php artisan tinker
\App\Core\Models\Subscription::with('tenant')->get();
```

### Sincronizar subscription manualmente:
```bash
php artisan tinker
$sub = \App\Core\Models\Subscription::first();
app(\App\Core\Services\SubscriptionService::class)->syncSubscriptionStatus($sub);
```

### Ver logs em tempo real:
```bash
tail -f storage/logs/laravel.log
```

---

**Próximo Passo Imediato**: Verificar se há subscriptions no banco e testar o evento `PAYMENT_CONFIRMED` que é o mais importante para ativar assinaturas.







