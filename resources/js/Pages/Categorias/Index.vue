<template>
    <AuthenticatedLayout :modules="modules">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Categorias</h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Gerencie as categorias de produtos
                    </p>
                </div>
                <div class="flex items-center gap-3 flex-wrap">
                    <!-- Filtro de Categoria Pai -->
                    <Select
                        v-model="parentFilter"
                        :options="parentOptions"
                        option-value="id"
                        option-label="nome"
                        placeholder="Todas as categorias"
                        class="w-48"
                        @update:modelValue="handleParentFilter"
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
                        Nova Categoria
                    </Button>
                </div>
            </div>

            <!-- DataTable -->
            <DataTable
                :columns="columns"
                :data="categorias.data || []"
                :loading="loading"
                :pagination="categorias"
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
                        @click="viewCategoria(row)"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </Button>
                    <Button
                        variant="ghost"
                        size="sm"
                        @click="editCategoria(row)"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </Button>
                    <Button
                        variant="ghost"
                        size="sm"
                        @click="deleteCategoria(row)"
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

                <template #cell.parent="{ value }">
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
                        Tem certeza que deseja excluir a categoria
                        <span class="font-semibold text-gray-900">
                            "{{ categoriaToDelete?.nome }}"
                        </span>?
                    </p>
                    <p class="text-sm text-red-600">
                        Esta ação não pode ser desfeita.
                    </p>
                    <div v-if="categoriaToDelete?.children?.length > 0" class="p-3 bg-yellow-50 border border-yellow-200 rounded-md">
                        <p class="text-sm text-yellow-800">
                            ⚠️ Esta categoria possui {{ categoriaToDelete.children.length }} subcategoria(s). Exclua-as primeiro.
                        </p>
                    </div>
                    <div v-if="categoriaToDelete?.produtos?.length > 0" class="p-3 bg-yellow-50 border border-yellow-200 rounded-md">
                        <p class="text-sm text-yellow-800">
                            ⚠️ Esta categoria possui {{ categoriaToDelete.produtos.length }} produto(s) associado(s).
                        </p>
                    </div>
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
                            :disabled="categoriaToDelete?.children?.length > 0 || categoriaToDelete?.produtos?.length > 0"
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
    categorias: {
        type: Object,
        default: () => ({
            data: [],
            current_page: 1,
            last_page: 1,
            per_page: 15,
            total: 0,
        }),
    },
    categoriasPrincipais: {
        type: Array,
        default: () => [],
    },
    filters: {
        type: Object,
        default: () => ({
            search: '',
            ativo: null,
            parent_id: null,
            sort_field: 'ordem',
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
const parentFilter = ref(props.filters.parent_id || '');

// Atualizar filtros quando props mudarem
watch(() => props.filters.ativo, (newValue) => {
    statusFilter.value = newValue !== null ? newValue.toString() : '';
});

watch(() => props.filters.parent_id, (newValue) => {
    parentFilter.value = newValue || '';
});

const statusOptions = [
    { value: '', label: 'Todos' },
    { value: '1', label: 'Ativas' },
    { value: '0', label: 'Inativas' },
];

const parentOptions = computed(() => {
    return [
        { id: '', nome: 'Todas as categorias' },
        { id: 'null', nome: 'Apenas principais' },
        ...props.categoriasPrincipais,
    ];
});

const columns = [
    { key: 'id', label: 'ID', sortable: true },
    { key: 'nome', label: 'Nome', sortable: true },
    { key: 'parent', label: 'Categoria Pai', sortable: false },
    { key: 'ordem', label: 'Ordem', sortable: true },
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
        '/categorias',
        { ...filters.value, search, page: 1 },
        {
            preserveState: true,
            preserveScroll: true,
            only: ['categorias', 'filters'],
            onFinish: () => {
                loading.value = false;
            },
        }
    );
};

const handleSort = ({ field, direction }) => {
    loading.value = true;
    router.get(
        '/categorias',
        { ...filters.value, sort_field: field, sort_direction: direction },
        {
            preserveState: true,
            preserveScroll: true,
            only: ['categorias', 'filters'],
            onFinish: () => {
                loading.value = false;
            },
        }
    );
};

const handlePageChange = (page) => {
    loading.value = true;
    router.get(
        '/categorias',
        { ...filters.value, page },
        {
            preserveState: true,
            preserveScroll: true,
            only: ['categorias', 'filters'],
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
        '/categorias',
        { ...filters.value, ativo, page: 1 },
        {
            preserveState: true,
            preserveScroll: true,
            only: ['categorias', 'filters'],
            onFinish: () => {
                loading.value = false;
            },
        }
    );
};

const handleParentFilter = (value) => {
    loading.value = true;
    const parent_id = value === '' ? null : value === 'null' ? 'null' : value;
    router.get(
        '/categorias',
        { ...filters.value, parent_id, page: 1 },
        {
            preserveState: true,
            preserveScroll: true,
            only: ['categorias', 'filters'],
            onFinish: () => {
                loading.value = false;
            },
        }
    );
};

const handleAction = ({ action, row }) => {
    switch (action) {
        case 'view':
            viewCategoria(row);
            break;
        case 'edit':
            editCategoria(row);
            break;
        case 'delete':
            deleteCategoria(row);
            break;
    }
};

const goToCreate = () => {
    router.visit('/categorias/create');
};

const viewCategoria = (categoria) => {
    router.visit(`/categorias/${categoria.id}`);
};

const editCategoria = (categoria) => {
    router.visit(`/categorias/${categoria.id}/edit`);
};

const categoriaToDelete = ref(null);
const showDeleteModal = ref(false);

const deleteCategoria = (categoria) => {
    categoriaToDelete.value = categoria;
    showDeleteModal.value = true;
};

const confirmDelete = () => {
    if (categoriaToDelete.value) {
        router.delete(`/categorias/${categoriaToDelete.value.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                success('Categoria excluída com sucesso!');
                showDeleteModal.value = false;
                categoriaToDelete.value = null;
            },
            onError: (errors) => {
                const errorMessage = errors.message || 'Erro ao excluir categoria. Tente novamente.';
                error(errorMessage);
            },
        });
    }
};

const cancelDelete = () => {
    showDeleteModal.value = false;
    categoriaToDelete.value = null;
};

const formatDate = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleDateString('pt-BR');
};
</script>



