# 🧪 Guia Rápido: Próximos Passos Após Receber Webhook

## ✅ O que já está funcionando

Você recebeu com sucesso o webhook `PAYMENT_CREATED`! Isso confirma:
- ✅ Webhook configurado corretamente no Asaas
- ✅ Rota `/api/webhooks/asaas` está acessível
- ✅ Controller está processando os dados
- ✅ Logs estão sendo registrados

---

## 📊 Análise do Webhook Recebido

**Evento**: `PAYMENT_CREATED`  
**Payment ID**: `pay_xjgp7mm5ol4pvtl1`  
**Customer ID**: `cus_000007253997`  
**Subscription**: `null` ⚠️

**Observação**: Este payment não está associado a uma subscription. Isso é normal se:
- Foi um pagamento avulso/teste criado manualmente
- Não faz parte de uma assinatura recorrente

---

## 🎯 Próximos Passos

### 1. Verificar Subscriptions no Banco

Execute no terminal:
```bash
php artisan tinker
```

Depois execute:
```php
// Ver todas as subscriptions
\App\Core\Models\Subscription::with('tenant')->get();

// Verificar subscriptions com asaas_subscription_id
\App\Core\Models\Subscription::whereNotNull('asaas_subscription_id')->get();
```

### 2. Testar o Evento Mais Importante: PAYMENT_CONFIRMED

O evento `PAYMENT_CONFIRMED` é o mais importante, pois é ele que **ativa a assinatura**.

**Como testar:**

#### Opção A: Registrar Novo Tenant (Recomendado)
1. Acesse `/register` no sistema
2. Preencha os dados e registre
3. Isso criará automaticamente:
   - Customer no Asaas
   - Subscription no Asaas (trial 14 dias)
   - Subscription local no banco

4. Depois, no painel do Asaas:
   - Vá em **Assinaturas**
   - Encontre a subscription criada
   - Crie um pagamento de teste
   - Confirme o pagamento
   - O webhook `PAYMENT_CONFIRMED` será disparado

#### Opção B: Criar Pagamento Manual no Asaas
1. No painel do Asaas, vá em **Cobranças** → **Nova Cobrança**
2. Crie uma cobrança de teste
3. Quando confirmar o pagamento, o webhook será disparado

### 3. Monitorar Logs em Tempo Real

Abra um terminal e execute:
```bash
# Windows PowerShell
Get-Content storage/logs/laravel.log -Wait

# Linux/Mac
tail -f storage/logs/laravel.log
```

Isso permitirá ver os webhooks chegando em tempo real.

### 4. O que Esperar no Log Quando PAYMENT_CONFIRMED Chegar

Quando o evento `PAYMENT_CONFIRMED` chegar, você deve ver:

```
[INFO] Asaas Webhook Received {"event":"PAYMENT_CONFIRMED",...}
[INFO] Payment confirmed - Subscription ativada {"subscription_id":1,...}
```

Se a subscription não for encontrada, verá:

```
[WARNING] Subscription não encontrada para payment confirmed
```

---

## 🔍 Verificar se Subscription Foi Ativada

Após receber `PAYMENT_CONFIRMED`, verifique no banco:

```php
// No tinker
$subscription = \App\Core\Models\Subscription::latest()->first();
echo "Status: " . $subscription->status . "\n"; // Deve ser 'active'
echo "Asaas Subscription ID: " . $subscription->asaas_subscription_id . "\n";
```

---

## ✅ Checklist de Testes

- [x] Webhook recebido (`PAYMENT_CREATED`)
- [ ] Verificar subscriptions no banco
- [ ] Testar `PAYMENT_CONFIRMED` (mais importante!)
- [ ] Verificar se status mudou para 'active'
- [ ] Testar outros eventos (opcional)

---

## 🚀 Ação Imediata Recomendada

**Teste o fluxo completo:**

1. **Registre um novo tenant** em `/register`
2. **Verifique no banco** se subscription foi criada
3. **No painel Asaas**, crie e confirme um pagamento
4. **Monitore os logs** para ver `PAYMENT_CONFIRMED`
5. **Verifique no banco** se status mudou para `active`

Isso validará todo o fluxo de integração!

---

**Status**: Webhook funcionando! ✅  
**Próximo**: Testar `PAYMENT_CONFIRMED` para validar ativação de assinatura







