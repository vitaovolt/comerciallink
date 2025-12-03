# 💾 Como Aumentar a Memória do PHP

## ✅ Solução Aplicada no Código

Já adicionei `ini_set('memory_limit', '512M');` no arquivo `public/index.php` para aumentar a memória automaticamente.

---

## 🔧 Outras Formas de Aumentar a Memória

### 1. **Via php.ini (Recomendado para Produção)**

1. Encontre o arquivo `php.ini`:
   ```bash
   # Windows
   php --ini
   
   # Linux/Mac
   php -i | grep "Loaded Configuration File"
   ```

2. Edite o arquivo e procure por:
   ```ini
   memory_limit = 128M
   ```

3. Altere para:
   ```ini
   memory_limit = 512M
   ```
   ou
   ```ini
   memory_limit = -1  ; Ilimitado (não recomendado para produção)
   ```

4. Reinicie o servidor web (Apache/Nginx) ou o PHP-FPM

---

### 2. **Via .htaccess (Apache)**

Se estiver usando Apache, adicione no arquivo `public/.htaccess`:

```apache
php_value memory_limit 512M
```

---

### 3. **Via Comando PHP**

Ao executar comandos artisan, você pode aumentar a memória:

```bash
php -d memory_limit=512M artisan migrate
php -d memory_limit=512M artisan serve
```

---

### 4. **Via Variável de Ambiente**

No Windows PowerShell:
```powershell
$env:PHP_MEMORY_LIMIT="512M"
php artisan serve
```

No Linux/Mac:
```bash
export PHP_MEMORY_LIMIT=512M
php artisan serve
```

---

## 🐛 Verificar Memória Atual

Para verificar o limite atual de memória:

```bash
php -i | grep memory_limit
```

Ou no código PHP:
```php
echo ini_get('memory_limit');
```

---

## ⚠️ Observações Importantes

1. **512M é suficiente** para a maioria das aplicações Laravel
2. **1G ou mais** pode ser necessário para operações muito pesadas
3. **-1 (ilimitado)** não é recomendado em produção por questões de segurança
4. **O problema pode não ser memória**, mas sim um loop infinito no código

---

## 🔍 Se o Problema Persistir

Se mesmo aumentando a memória o erro continuar, o problema provavelmente é um **loop infinito** no código. Verifique:

1. ✅ Global Scopes que chamam outros Global Scopes
2. ✅ Relacionamentos Eloquent que causam loops
3. ✅ Middleware que se chama recursivamente
4. ✅ Event listeners que disparam outros eventos infinitamente

**Já corrigimos o loop no TenantService**, mas se o erro persistir, pode haver outro problema.

---

**Status:** ✅ Memória aumentada para 512M no `public/index.php`

