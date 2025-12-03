# 📚 Guia: Categorias e Variações de Produtos

## 🎯 Visão Geral

### **Categorias**
Sistema hierárquico (pai/filho) para organizar produtos em categorias e subcategorias.

**Exemplo:**
```
Eletrônicos (categoria pai)
  ├── Smartphones (subcategoria)
  ├── Tablets (subcategoria)
  └── Notebooks (subcategoria)
      ├── Gaming (sub-subcategoria)
      └── Profissional (sub-subcategoria)
```

**Funcionalidades:**
- ✅ Estrutura hierárquica (parent_id)
- ✅ Ordenação (campo `ordem`)
- ✅ Slug para URLs amigáveis
- ✅ Soft deletes
- ✅ Isolamento multitenant

### **Variações de Produtos**
Permite criar variações de um mesmo produto (tamanho, cor, modelo, etc.).

**Exemplo:**
```
Produto: Camiseta Básica
  ├── Variação: Tamanho P (preço adicional: R$ 0,00)
  ├── Variação: Tamanho M (preço adicional: R$ 0,00)
  ├── Variação: Tamanho G (preço adicional: R$ 5,00)
  └── Variação: Tamanho GG (preço adicional: R$ 10,00)
```

**Funcionalidades:**
- ✅ Múltiplas variações por produto
- ✅ Preço adicional por variação
- ✅ Estoque individual por variação
- ✅ Código e código de barras por variação
- ✅ Ordenação
- ✅ Soft deletes

---

## 📊 Estrutura de Dados

### **Tabela: categorias**
```sql
- id
- tenant_id (FK)
- nome (ex: "Eletrônicos")
- slug (ex: "eletronicos")
- parent_id (FK para categorias - NULL = categoria principal)
- ordem (para ordenação)
- descricao
- ativo (boolean)
- created_at, updated_at, deleted_at
```

### **Tabela: produto_variacoes**
```sql
- id
- tenant_id (FK)
- produto_id (FK)
- nome (ex: "Tamanho P", "Cor Vermelha")
- codigo (opcional)
- codigo_barras (opcional)
- preco_adicional (decimal)
- estoque_atual (decimal)
- ativo (boolean)
- ordem (para ordenação)
- created_at, updated_at, deleted_at
```

---

## ✅ O que JÁ está implementado

### Backend
1. ✅ **Migrações** criadas
2. ✅ **Models** com relacionamentos
3. ✅ **Relacionamentos** no Model Produto
4. ✅ **Service** carrega categorias no Controller

### Frontend
1. ✅ **Select de categoria** no formulário (Create/Edit)
2. ✅ **Listagem** mostra categoria na tabela
3. ✅ **Visualização** mostra categoria no Show

---

## ❌ O que FALTA implementar

### 1. **CRUD de Categorias** (Backend + Frontend)
- [ ] Controller `CategoriaController`
- [ ] Service `CategoriaService`
- [ ] Requests (Store/Update)
- [ ] Rotas
- [ ] Páginas Vue (Index, Create, Edit, Show)

### 2. **Gestão de Variações no Frontend**
- [ ] Seção de variações no formulário de produtos
- [ ] Adicionar/editar/remover variações
- [ ] Exibir variações na visualização
- [ ] Backend já suporta (via relacionamento)

### 3. **Melhorias no Select de Categorias**
- [ ] Mostrar hierarquia (pai > filho)
- [ ] Agrupar por categoria pai
- [ ] Busca/filtro no select

---

## 🔧 Como Funciona Atualmente

### **Categorias**
1. **No formulário de produtos:**
   - Existe um `<Select>` que lista todas as categorias
   - Apenas categorias principais (sem parent_id) são mostradas
   - O produto é associado a uma categoria

2. **No backend:**
   - `ProdutoController` busca categorias ativas
   - Passa para o frontend via Inertia
   - Validação garante que categoria pertence ao tenant

### **Variações**
1. **Atualmente:**
   - Estrutura criada no banco
   - Models e relacionamentos prontos
   - **MAS não há interface no frontend**

2. **Como deveria funcionar:**
   - Seção "Variações" no formulário de produtos
   - Botão "Adicionar Variação"
   - Lista de variações com campos: nome, código, preço adicional, estoque
   - Salvar variações junto com o produto

---

## 🚀 Próximos Passos para Implementar

### **FASE 1: CRUD de Categorias** (Prioridade Alta)
1. Criar Controller, Service, Requests
2. Criar rotas
3. Criar páginas Vue (Index, Create, Edit, Show)
4. Adicionar link no menu

### **FASE 2: Gestão de Variações** (Prioridade Média)
1. Adicionar seção no formulário de produtos
2. Componente para gerenciar variações
3. Salvar variações no backend
4. Exibir variações na visualização

### **FASE 3: Melhorias** (Prioridade Baixa)
1. Select hierárquico de categorias
2. Drag & drop para ordenar variações
3. Upload de imagens por variação

---

## 💡 Exemplos de Uso

### **Cenário 1: Produto Simples**
- Produto: "Notebook Dell"
- Categoria: "Eletrônicos > Notebooks"
- Variações: Nenhuma (produto simples)

### **Cenário 2: Produto com Variações**
- Produto: "Camiseta Básica"
- Categoria: "Roupas > Camisetas"
- Variações:
  - Tamanho P (estoque: 10)
  - Tamanho M (estoque: 15)
  - Tamanho G (estoque: 8, preço +R$ 5,00)

### **Cenário 3: Produto com Múltiplas Variações**
- Produto: "Smartphone XYZ"
- Categoria: "Eletrônicos > Smartphones"
- Variações:
  - 64GB Preto (estoque: 5)
  - 128GB Preto (estoque: 3, preço +R$ 200,00)
  - 128GB Branco (estoque: 2, preço +R$ 200,00)

---

## 📝 Notas Importantes

1. **Categorias são opcionais** - Produto pode não ter categoria
2. **Variações são opcionais** - Produto pode não ter variações
3. **Estoque pode ser controlado por variação** - Cada variação tem seu próprio estoque
4. **Preço base + preço adicional** - Preço final = preço_venda + preco_adicional da variação
5. **Isolamento multitenant** - Tudo isolado por tenant

---

**Criado em**: 28 de Novembro de 2025



