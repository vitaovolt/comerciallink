# 🔔 Guia: Como Configurar Webhook do Asaas

Este guia explica passo a passo como configurar o webhook do Asaas para receber notificações de eventos de pagamento e assinatura.

---

## 📋 Pré-requisitos

- ✅ Conta no Asaas criada
- ✅ API Key configurada no `.env`
- ✅ Sistema rodando e acessível publicamente (ou usando ngrok para testes locais)

## ⚠️ Versão da API

**IMPORTANTE**: Nosso sistema está usando a **API v3** do Asaas.

- **Sandbox**: `https://sandbox.asaas.com/api/v3`
- **Produção**: `https://api.asaas.com/v3`

Ao configurar o webhook no painel do Asaas, certifique-se de selecionar a **versão v3** da API.

---

## 🚀 Passo a Passo

### Passo 1: Obter URL Pública do Webhook

#### Para Produção:
```
https://seudominio.com/api/webhooks/asaas
```

#### Para Testes Locais (usando ngrok):

1. **Instalar ngrok** (se ainda não tiver):
   - Download: https://ngrok.com/download
   - Ou via npm: `npm install -g ngrok`

2. **Iniciar ngrok**:
   ```bash
   ngrok http 8000
   ```

3. **Copiar a URL HTTPS** gerada (exemplo: `https://abc123.ngrok.io`)

4. **URL completa do webhook**:
   ```
   https://abc123.ngrok.io/api/webhooks/asaas
   ```

---

### Passo 2: Acessar Painel do Asaas

1. Acesse: https://www.asaas.com/ (ou https://sandbox.asaas.com/ para testes)
2. Faça login na sua conta
3. No menu lateral, vá em **Configurações** → **Integrações** → **Webhooks**

---

### Passo 3: Configurar Webhook

1. **Clique em "Adicionar Webhook"** ou "Novo Webhook"

2. **Preencha os campos**:
   - **URL**: Cole a URL do webhook (obtida no Passo 1)
   - **Versão da API**: ⚠️ **Selecione "v3"** ou **"API v3"** (esta é a versão que estamos usando)
   - **Descrição** (opcional): "Webhook Sistema SaaS"
   - **Eventos**: Selecione os eventos que deseja receber:
     - ✅ `PAYMENT_CREATED` - Pagamento criado
     - ✅ `PAYMENT_CONFIRMED` - Pagamento confirmado
     - ✅ `PAYMENT_RECEIVED` - Pagamento recebido
     - ✅ `PAYMENT_REFUSED` - Pagamento recusado
     - ✅ `PAYMENT_OVERDUE` - Pagamento vencido
     - ✅ `SUBSCRIPTION_DELETED` - Assinatura cancelada

3. **Clique em "Salvar"**

**⚠️ IMPORTANTE**: Certifique-se de selecionar a **versão v3** da API, pois é essa a versão que nosso sistema está usando:
- Sandbox: `https://sandbox.asaas.com/api/v3`
- Produção: `https://api.asaas.com/v3`

---

### Passo 4: Testar Webhook

#### Opção 1: Teste Manual via Asaas

1. No painel do Asaas, vá em **Webhooks**
2. Encontre o webhook criado
3. Clique em **"Testar"** ou **"Enviar Teste"**
4. Verifique os logs do Laravel:
   ```bash
   tail -f storage/logs/laravel.log
   ```

#### Opção 2: Criar Pagamento de Teste

1. No painel do Asaas, crie um pagamento de teste
2. O webhook será disparado automaticamente
3. Verifique os logs para confirmar recebimento

---

## 🧪 Testando Localmente com ngrok

### 1. Iniciar Servidor Laravel

```bash
php artisan serve
```

### 2. Iniciar ngrok (em outro terminal)

```bash
ngrok http 8000
```

### 3. Copiar URL do ngrok

Exemplo: `https://abc123.ngrok.io`

### 4. Configurar Webhook no Asaas

Use a URL: `https://abc123.ngrok.io/api/webhooks/asaas`

**⚠️ IMPORTANTE**: A URL do ngrok muda a cada vez que você reinicia. 
Se reiniciar o ngrok, precisará atualizar a URL no painel do Asaas.

---

## 📝 Verificar Logs

### Ver logs em tempo real:

```bash
# Linux/Mac
tail -f storage/logs/laravel.log

# Windows PowerShell
Get-Content storage/logs/laravel.log -Wait
```

### O que procurar nos logs:

```
[2025-11-26 12:00:00] local.INFO: Asaas Webhook Received {"event":"PAYMENT_CONFIRMED",...}
[2025-11-26 12:00:00] local.INFO: Payment confirmed - Subscription ativada {"subscription_id":1,...}
```

---

## ✅ Checklist de Configuração

- [ ] URL do webhook obtida (produção ou ngrok)
- [ ] Webhook criado no painel do Asaas
- [ ] Eventos selecionados corretamente
- [ ] Webhook testado e funcionando
- [ ] Logs verificados e sem erros

---

## 🐛 Troubleshooting

### Problema: Webhook não está chegando

**Soluções:**
1. Verifique se a URL está acessível publicamente
2. Verifique se o ngrok está rodando (para testes locais)
3. Verifique se a URL está correta no painel do Asaas
4. Verifique os logs do Laravel para erros
5. Teste a URL manualmente (deve retornar JSON)

### Problema: Erro 419 (CSRF Token)

**Solução:**
A rota já está configurada sem CSRF. Se ainda der erro, verifique:
- Se a rota está correta em `routes/web.php`
- Se o middleware CSRF está desabilitado para essa rota

### Problema: Webhook chega mas não processa

**Soluções:**
1. Verifique os logs do Laravel
2. Verifique se o evento está sendo tratado no `AsaasWebhookController`
3. Verifique se a subscription existe no banco de dados
4. Verifique se o `asaas_subscription_id` está correto

---

## 🔒 Segurança

### Validação de Webhook (Opcional)

Para maior segurança, você pode validar o webhook usando um secret:

1. **No painel do Asaas**, configure um "Webhook Secret"
2. **No `.env`**, adicione:
   ```env
   ASAAS_WEBHOOK_SECRET=seu_secret_aqui
   ```
3. **No `AsaasWebhookController`**, adicione validação:
   ```php
   $secret = config('asaas.webhook_secret');
   if ($secret && $request->header('X-Asaas-Signature') !== hash_hmac('sha256', $request->getContent(), $secret)) {
       abort(403, 'Invalid webhook signature');
   }
   ```

---

## 📚 Recursos

- **Documentação Asaas**: https://docs.asaas.com/
- **ngrok**: https://ngrok.com/
- **Logs Laravel**: `storage/logs/laravel.log`

---

## 🎯 Próximos Passos

Após configurar o webhook:

1. ✅ Testar recebimento de eventos
2. ✅ Verificar atualização automática de status
3. ✅ Testar fluxo completo: registro → trial → pagamento → ativação
4. ✅ Monitorar logs para garantir que tudo está funcionando

---

**Última Atualização**: 26 de Novembro de 2025  
**Status**: Guia Completo

