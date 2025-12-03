# 🧹 Guia: Limpeza de Dados de Teste

## Comando Criado

Foi criado o comando Artisan `clean:test-data` para limpar todos os dados de teste do sistema.

---

## 📋 O que é Limpado

O comando remove **TODOS** os seguintes dados:

- ✅ **Tenants** (todos os tenants)
- ✅ **Users** (todos os usuários)
- ✅ **Subscriptions** (todas as assinaturas)
- ✅ **Roles** (todas as roles)
- ✅ **Tenant Modules** (relacionamentos tenant-módulo)
- ✅ **User Roles** (relacionamentos user-role)
- ✅ **Role Permissions** (relacionamentos role-permission)
- ✅ **Sessions** (todas as sessões ativas)
- ✅ **Password Reset Tokens** (todos os tokens de reset)

---

## 🚀 Como Usar

### Opção 1: Com Confirmação (Recomendado)

```bash
php artisan clean:test-data
```

O comando pedirá confirmação antes de executar.

### Opção 2: Sem Confirmação (Forçar)

```bash
php artisan clean:test-data --force
```

Executa imediatamente sem pedir confirmação.

### Opção 3: Manter Usuário Admin

```bash
php artisan clean:test-data --keep-admin
```

Mantém o usuário admin padrão (se existir) e remove todos os outros.

### Opção 4: Combinar Opções

```bash
php artisan clean:test-data --force --keep-admin
```

Força a execução e mantém o usuário admin.

---

## ⚠️ ATENÇÃO

- **Este comando é DESTRUTIVO** - todos os dados serão permanentemente removidos
- **Não há como desfazer** após a execução
- Use apenas em ambiente de **desenvolvimento/testes**
- **NUNCA** execute em produção sem backup

---

## 📊 Exemplo de Saída

```
🧹 Iniciando limpeza de dados de teste...

1️⃣  Limpando tabelas pivot...
   ✅ Tabelas pivot limpas
2️⃣  Limpando roles...
   ✅ Roles limpas
3️⃣  Limpando subscriptions...
   ✅ Subscriptions limpas
4️⃣  Limpando tenant_modules...
   ✅ Tenant modules limpos
5️⃣  Limpando users...
   ✅ Users limpos
6️⃣  Limpando tenants...
   ✅ Tenants limpos
7️⃣  Limpando sessions e tokens...
   ✅ Sessions e tokens limpos

✅ Limpeza concluída com sucesso!

📊 Resumo da limpeza:
+------------------------+----------------------+
| Tabela                 | Registros Removidos |
+------------------------+----------------------+
| Tenants                | 5                    |
| Users                  | 12                   |
| Subscriptions          | 5                    |
| Roles                  | 15                   |
| Tenant Modules         | 8                    |
| User Roles            | 20                   |
| Role Permissions       | 45                   |
| Sessions               | 3                    |
| Password Reset Tokens  | 0                    |
+------------------------+----------------------+
```

---

## 🔄 Após a Limpeza

Após executar o comando, você pode:

1. **Registrar novos tenants** em `/register`
2. **Executar seeders** se necessário:
   ```bash
   php artisan db:seed --class=ModuleSeeder
   ```
3. **Começar testes do zero** com dados limpos

---

## 🛡️ Segurança

- O comando usa **transações** - se algo der errado, tudo é revertido
- Ordem de limpeza respeita **foreign keys**
- Logs detalhados de cada etapa
- Resumo final mostra quantos registros foram removidos

---

## 💡 Dicas

- Execute antes de começar uma nova rodada de testes
- Use `--keep-admin` se quiser manter um usuário admin para testes
- Combine com `--force` para automação em scripts
- Verifique o resumo final para confirmar que tudo foi limpo

---

**Status**: ✅ Comando criado e pronto para uso!






