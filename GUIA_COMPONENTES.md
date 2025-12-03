# 🎨 Guia de Componentes - Sistema de Componentes Reutilizáveis

Este documento descreve todos os componentes reutilizáveis disponíveis no sistema.

---

## 📦 Componentes Disponíveis

### 1. **Button** - Botões Padronizados

Componente de botão com múltiplas variantes e tamanhos.

```vue
<template>
    <Button variant="primary" size="md" @click="handleClick">
        Salvar
    </Button>
    
    <Button variant="danger" size="sm" :loading="isDeleting">
        Excluir
    </Button>
    
    <Button variant="ghost" :disabled="!canEdit">
        Editar
    </Button>
</template>

<script setup>
import { Button } from '@/Shared/Components';
</script>
```

**Props:**
- `variant`: `primary` | `secondary` | `success` | `danger` | `warning` | `info` | `ghost` | `outline`
- `size`: `xs` | `sm` | `md` | `lg` | `xl`
- `disabled`: Boolean
- `loading`: Boolean
- `label`: String
- `fullWidth`: Boolean

---

### 2. **Input** - Campo de Texto

Campo de entrada de texto com suporte a ícones, validação e mensagens de erro.

```vue
<template>
    <Input
        v-model="form.email"
        label="Email"
        type="email"
        placeholder="seu@email.com"
        :error="errors.email"
        helper="Digite seu endereço de email"
        required
    >
        <template #prefix>
            <svg class="h-5 w-5 text-gray-400">...</svg>
        </template>
    </Input>
</template>

<script setup>
import { Input } from '@/Shared/Components';
</script>
```

**Props:**
- `modelValue`: String | Number
- `type`: String (text, email, password, number, etc)
- `label`: String
- `placeholder`: String
- `error`: String
- `helper`: String
- `disabled`: Boolean
- `readonly`: Boolean
- `required`: Boolean
- `prefixIcon`: String | Object
- `suffixIcon`: String | Object

---

### 3. **Select** - Campo de Seleção

Campo de seleção com suporte a arrays de objetos ou strings.

```vue
<template>
    <Select
        v-model="form.category"
        label="Categoria"
        :options="categories"
        option-value="id"
        option-label="name"
        placeholder="Selecione uma categoria"
        :error="errors.category"
    />
</template>

<script setup>
import { Select } from '@/Shared/Components';

const categories = [
    { id: 1, name: 'Categoria 1' },
    { id: 2, name: 'Categoria 2' },
];
</script>
```

**Props:**
- `modelValue`: String | Number
- `label`: String
- `options`: Array (obrigatório)
- `optionValue`: String (default: 'value')
- `optionLabel`: String (default: 'label')
- `placeholder`: String
- `error`: String
- `helper`: String
- `disabled`: Boolean
- `required`: Boolean

---

### 4. **Textarea** - Área de Texto

Campo de texto multilinha com contador de caracteres.

```vue
<template>
    <Textarea
        v-model="form.description"
        label="Descrição"
        :rows="5"
        :maxlength="500"
        :error="errors.description"
    />
</template>

<script setup>
import { Textarea } from '@/Shared/Components';
</script>
```

**Props:**
- `modelValue`: String
- `label`: String
- `placeholder`: String
- `rows`: Number (default: 3)
- `maxlength`: Number
- `error`: String
- `helper`: String
- `disabled`: Boolean
- `readonly`: Boolean
- `required`: Boolean

---

### 5. **DataTable** - Tabela de Dados

Tabela completa com paginação, busca, ordenação e ações.

```vue
<template>
    <DataTable
        :columns="columns"
        :data="items"
        :pagination="pagination"
        :loading="loading"
        :actions="actions"
        @search="handleSearch"
        @sort="handleSort"
        @page-change="handlePageChange"
        @action="handleAction"
    >
        <template #cell.status="{ value }">
            <span :class="value === 'active' ? 'text-green-600' : 'text-red-600'">
                {{ value }}
            </span>
        </template>
        
        <template #actions="{ row }">
            <Button variant="ghost" size="sm" @click="edit(row)">Editar</Button>
            <Button variant="danger" size="sm" @click="remove(row)">Excluir</Button>
        </template>
    </DataTable>
</template>

<script setup>
import { DataTable, Button } from '@/Shared/Components';

const columns = [
    { key: 'id', label: 'ID', sortable: true },
    { key: 'name', label: 'Nome', sortable: true },
    { key: 'email', label: 'Email', sortable: true },
    { key: 'created_at', label: 'Criado em', sortable: true, format: 'date' },
];

const actions = [
    { key: 'edit', label: 'Editar', variant: 'ghost' },
    { key: 'delete', label: 'Excluir', variant: 'danger' },
];
</script>
```

**Props:**
- `columns`: Array (obrigatório)
- `data`: Array
- `loading`: Boolean
- `pagination`: Object
- `actions`: Array
- `search`: String
- `sortField`: String
- `sortDirection`: String (`asc` | `desc`)

**Formatações disponíveis:**
- `date`: Data (DD/MM/YYYY)
- `datetime`: Data e hora
- `currency`: Moeda (R$)
- `boolean`: Sim/Não

---

### 6. **Modal** - Modal Reutilizável

Modal com animações e slots para header, content e footer.

```vue
<template>
    <Button @click="showModal = true">Abrir Modal</Button>
    
    <Modal
        v-model="showModal"
        title="Confirmar Exclusão"
        max-width="md"
        @close="handleClose"
    >
        <p>Tem certeza que deseja excluir este item?</p>
        
        <template #footer>
            <div class="flex justify-end gap-2">
                <Button variant="ghost" @click="showModal = false">Cancelar</Button>
                <Button variant="danger" @click="confirmDelete">Confirmar</Button>
            </div>
        </template>
    </Modal>
</template>

<script setup>
import { Modal, Button } from '@/Shared/Components';
import { ref } from 'vue';

const showModal = ref(false);
</script>
```

**Props:**
- `modelValue`: Boolean
- `title`: String
- `maxWidth`: `sm` | `md` | `lg` | `xl` | `2xl` | `full`
- `showClose`: Boolean
- `closeOnBackdrop`: Boolean

---

### 7. **Alert** - Mensagens de Alerta

Componente para exibir mensagens de sucesso, erro, aviso ou informação.

```vue
<template>
    <Alert
        type="success"
        title="Sucesso!"
        message="Operação realizada com sucesso."
        :dismissible="true"
        @dismiss="handleDismiss"
    />
    
    <Alert type="error" title="Erro" :dismissible="true">
        Ocorreu um erro ao processar sua solicitação.
    </Alert>
</template>

<script setup>
import { Alert } from '@/Shared/Components';
</script>
```

**Props:**
- `type`: `success` | `error` | `warning` | `info`
- `title`: String
- `message`: String
- `dismissible`: Boolean

---

### 8. **Toast** - Notificações Toast

Notificações temporárias no canto da tela (já incluído no layout).

```vue
<template>
    <Button @click="showSuccess">Sucesso</Button>
    <Button @click="showError">Erro</Button>
</template>

<script setup>
import { Button } from '@/Shared/Components';
import { useToast } from '@/Shared/Composables/useToast';

const { success, error, warning, info } = useToast();

const showSuccess = () => {
    success('Operação realizada com sucesso!');
};

const showError = () => {
    error('Ocorreu um erro ao processar.');
};
</script>
```

**Composable `useToast`:**
- `success(message, duration?)`
- `error(message, duration?)`
- `warning(message, duration?)`
- `info(message, duration?)`
- `addToast(message, type, duration)`
- `removeToast(id)`
- `clear()`

---

### 9. **Loading** - Indicador de Carregamento

Spinner de carregamento com diferentes tamanhos.

```vue
<template>
    <Loading size="md" text="Carregando..." />
    
    <Loading :full-screen="true" color="indigo" />
</template>

<script setup>
import { Loading } from '@/Shared/Components';
</script>
```

**Props:**
- `size`: `xs` | `sm` | `md` | `lg` | `xl`
- `text`: String
- `fullScreen`: Boolean
- `color`: `indigo` | `white` | `gray`

---

### 10. **Card** - Card Reutilizável

Container de card com header, content e footer.

```vue
<template>
    <Card title="Título do Card" subtitle="Subtítulo opcional">
        <p>Conteúdo do card</p>
        
        <template #footer>
            <Button>Ação</Button>
        </template>
    </Card>
</template>

<script setup>
import { Card, Button } from '@/Shared/Components';
</script>
```

**Props:**
- `title`: String
- `subtitle`: String
- `padding`: `none` | `sm` | `md` | `lg`
- `shadow`: Boolean
- `bordered`: Boolean

---

## 🚀 Como Usar

### Import Individual

```vue
<script setup>
import Button from '@/Shared/Components/Button.vue';
import Input from '@/Shared/Components/Input.vue';
</script>
```

### Import Múltiplo (via index.js)

```vue
<script setup>
import { Button, Input, Modal, DataTable } from '@/Shared/Components';
</script>
```

---

## 📝 Exemplos Completos

### Formulário Completo

```vue
<template>
    <Card title="Novo Cliente">
        <form @submit.prevent="handleSubmit">
            <div class="space-y-4">
                <Input
                    v-model="form.name"
                    label="Nome"
                    :error="errors.name"
                    required
                />
                
                <Input
                    v-model="form.email"
                    label="Email"
                    type="email"
                    :error="errors.email"
                />
                
                <Select
                    v-model="form.category"
                    label="Categoria"
                    :options="categories"
                    :error="errors.category"
                />
                
                <Textarea
                    v-model="form.notes"
                    label="Observações"
                    :rows="4"
                />
            </div>
            
            <template #footer>
                <div class="flex justify-end gap-2">
                    <Button variant="ghost" @click="cancel">Cancelar</Button>
                    <Button type="submit" :loading="saving">Salvar</Button>
                </div>
            </template>
        </form>
    </Card>
</template>

<script setup>
import { ref } from 'vue';
import { Card, Input, Select, Textarea, Button } from '@/Shared/Components';
import { useToast } from '@/Shared/Composables/useToast';

const { success, error } = useToast();
const saving = ref(false);
const form = ref({ name: '', email: '', category: '', notes: '' });
const errors = ref({});
</script>
```

---

## 🎯 Boas Práticas

1. **Sempre use componentes compartilhados** ao invés de criar novos
2. **Mantenha consistência** usando as mesmas variantes e tamanhos
3. **Use slots** para customização quando necessário
4. **Valide formulários** usando as props `error` dos inputs
5. **Use Toast** para feedback de ações (sucesso, erro, etc)
6. **Use Loading** para indicar operações assíncronas

---

**Boa sorte! 🚀**







