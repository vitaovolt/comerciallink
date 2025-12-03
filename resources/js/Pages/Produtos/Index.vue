<template>
    <AuthenticatedLayout :modules="modules">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Produtos</h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Gerencie seus produtos cadastrados
                    </p>
                </div>
                <div class="flex items-center gap-3 flex-wrap">
                    <!-- Filtro de Categoria -->
                    <Select
                        v-model="categoriaFilter"
                        :options="categoriaOptions"
                        option-value="id"
                        option-label="nome"
                        placeholder="Todas as categorias"
                        class="w-48"
                        @update:modelValue="handleCategoriaFilter"
                    />
                    <!-- Filtro de Status -->
                    <Select
                        v-model="statusFilter"
                        :options="statusOptions"
                        option-value="value"
                        option-label="label"
                        placeholder="Todos"
                        class="w-40"
                        @update:modelValue="handleStatusFilter"
                    />
                    <Button @click="goToCreate" variant="primary">
                        <svg class="mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Novo Produto
                    </Button>
                </div>
            </div>

            <!-- DataTable -->
            <DataTable
                :columns="columns"
                :data="produtos.data || []"
                :loading="loading"
                :pagination="produtos"
                :actions="actions"
                :search="filters.search"
                :sort-field="filters.sort_field"
                :sort-direction="filters.sort_direction"
                @search="handleSearch"
                @sort="handleSort"
                @page-change="handlePageChange"
                @action="handleAction"
            >
                <template #actions="{ row }">
                    <Button
                        variant="ghost"
                        size="sm"
                        @click="viewProduto(row)"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </Button>
                    <Button
                        variant="ghost"
                        size="sm"
                        @click="editProduto(row)"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </Button>
                    <Button
                        variant="ghost"
                        size="sm"
                        @click="deleteProduto(row)"
                    >
                        <svg class="h-4 w-4 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </Button>
                </template>

                <template #cell.ativo="{ value }">
                    <span
                        :class="[
                            'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                            value ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800',
                        ]"
                    >
                        {{ value ? 'Ativo' : 'Inativo' }}
                    </span>
                </template>

                <template #cell.preco_venda="{ value }">
                    {{ formatCurrency(value) }}
                </template>

                <template #cell.estoque_atual="{ value, row }">
                    <div class="flex items-center gap-2">
                        <span>{{ formatNumber(value) }} {{ row.unidade_medida || 'UN' }}</span>
                        <span
                            v-if="row.controla_estoque && row.estoque_atual <= row.estoque_minimo"
                            class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800"
                        >
                            Estoque Baixo
                        </span>
                    </div>
                </template>

                <template #cell.categoria="{ value }">
                    {{ value?.nome || '-' }}
                </template>

                <template #cell.created_at="{ value }">
                    {{ formatDate(value) }}
                </template>
            </DataTable>

            <!-- Modal de Confirmação de Exclusão -->
            <Modal
                v-model="showDeleteModal"
                title="Confirmar Exclusão"
                max-width="md"
            >
                <div class="space-y-4">
                    <p class="text-sm text-gray-500">
                        Tem certeza que deseja excluir o produto
                        <span class="font-semibold text-gray-900">
                            "{{ produtoToDelete?.nome }}"
                        </span>?
                    </p>
                    <p class="text-sm text-red-600">
                        Esta ação não pode ser desfeita.
                    </p>
                </div>

                <template #footer>
                    <div class="flex justify-end gap-3">
                        <Button
                            variant="ghost"
                            @click="cancelDelete"
                        >
                            Cancelar
                        </Button>
                        <Button
                            variant="danger"
                            @click="confirmDelete"
                        >
                            Excluir
                        </Button>
                    </div>
                </template>
            </Modal>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/Authenticated.vue';
import { DataTable, Button, Modal, Select } from '@/Shared/Components';
import { useToast } from '@/Shared/Composables/useToast';

const page = usePage();
const { success, error } = useToast();

const props = defineProps({
    produtos: {
        type: Object,
        default: () => ({
            data: [],
            current_page: 1,
            last_page: 1,
            per_page: 15,
            total: 0,
        }),
    },
    categorias: {
        type: Array,
        default: () => [],
    },
    filters: {
        type: Object,
        default: () => ({
            search: '',
            ativo: null,
            categoria_id: null,
            sort_field: 'nome',
            sort_direction: 'asc',
        }),
    },
    modules: {
        type: Array,
        default: () => [],
    },
});

const loading = ref(false);

const filters = computed(() => props.filters);

const statusFilter = ref(props.filters.ativo !== null ? props.filters.ativo.toString() : '');
const categoriaFilter = ref(props.filters.categoria_id || '');

// Atualizar filtros quando props mudarem
watch(() => props.filters.ativo, (newValue) => {
    statusFilter.value = newValue !== null ? newValue.toString() : '';
});

watch(() => props.filters.categoria_id, (newValue) => {
    categoriaFilter.value = newValue || '';
});

const statusOptions = [
    { value: '', label: 'Todos' },
    { value: '1', label: 'Ativos' },
    { value: '0', label: 'Inativos' },
];

const categoriaOptions = computed(() => {
    return [
        { id: '', nome: 'Todas as categorias' },
        ...props.categorias,
    ];
});

const columns = [
    { key: 'id', label: 'ID', sortable: true },
    { key: 'nome', label: 'Nome', sortable: true },
    { key: 'codigo', label: 'Código', sortable: true },
    { key: 'categoria', label: 'Categoria', sortable: false },
    { key: 'preco_venda', label: 'Preço de Venda', sortable: true },
    { key: 'estoque_atual', label: 'Estoque', sortable: true },
    { key: 'ativo', label: 'Status', sortable: true },
    { key: 'created_at', label: 'Cadastrado em', sortable: true },
];

const actions = [
    { key: 'view', label: 'Visualizar', variant: 'ghost' },
    { key: 'edit', label: 'Editar', variant: 'ghost' },
    { key: 'delete', label: 'Excluir', variant: 'danger' },
];

const handleSearch = (search) => {
    loading.value = true;
    router.get(
        '/produtos',
        { ...filters.value, search, page: 1 },
        {
            preserveState: true,
            preserveScroll: true,
            only: ['produtos', 'filters'],
            onFinish: () => {
                loading.value = false;
            },
        }
    );
};

const handleSort = ({ field, direction }) => {
    loading.value = true;
    router.get(
        '/produtos',
        { ...filters.value, sort_field: field, sort_direction: direction },
        {
            preserveState: true,
            preserveScroll: true,
            only: ['produtos', 'filters'],
            onFinish: () => {
                loading.value = false;
            },
        }
    );
};

const handlePageChange = (page) => {
    loading.value = true;
    router.get(
        '/produtos',
        { ...filters.value, page },
        {
            preserveState: true,
            preserveScroll: true,
            only: ['produtos', 'filters'],
            onFinish: () => {
                loading.value = false;
            },
        }
    );
};

const handleStatusFilter = (value) => {
    loading.value = true;
    const ativo = value === '' ? null : value === '1';
    router.get(
        '/produtos',
        { ...filters.value, ativo, page: 1 },
        {
            preserveState: true,
            preserveScroll: true,
            only: ['produtos', 'filters'],
            onFinish: () => {
                loading.value = false;
            },
        }
    );
};

const handleCategoriaFilter = (value) => {
    loading.value = true;
    const categoria_id = value === '' ? null : value;
    router.get(
        '/produtos',
        { ...filters.value, categoria_id, page: 1 },
        {
            preserveState: true,
            preserveScroll: true,
            only: ['produtos', 'filters'],
            onFinish: () => {
                loading.value = false;
            },
        }
    );
};

const handleAction = ({ action, row }) => {
    switch (action) {
        case 'view':
            viewProduto(row);
            break;
        case 'edit':
            editProduto(row);
            break;
        case 'delete':
            deleteProduto(row);
            break;
    }
};

const goToCreate = () => {
    router.visit('/produtos/create');
};

const viewProduto = (produto) => {
    router.visit(`/produtos/${produto.id}`);
};

const editProduto = (produto) => {
    router.visit(`/produtos/${produto.id}/edit`);
};

const produtoToDelete = ref(null);
const showDeleteModal = ref(false);

const deleteProduto = (produto) => {
    produtoToDelete.value = produto;
    showDeleteModal.value = true;
};

const confirmDelete = () => {
    if (produtoToDelete.value) {
        router.delete(`/produtos/${produtoToDelete.value.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                success('Produto excluído com sucesso!');
                showDeleteModal.value = false;
                produtoToDelete.value = null;
            },
            onError: () => {
                error('Erro ao excluir produto. Tente novamente.');
            },
        });
    }
};

const cancelDelete = () => {
    showDeleteModal.value = false;
    produtoToDelete.value = null;
};

const formatCurrency = (value) => {
    if (!value && value !== 0) return '-';
    return new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL',
    }).format(value);
};

const formatNumber = (value) => {
    if (!value && value !== 0) return '0';
    return new Intl.NumberFormat('pt-BR', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 3,
    }).format(value);
};

const formatDate = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleDateString('pt-BR');
};
</script>



