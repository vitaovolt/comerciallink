<template>
    <AuthenticatedLayout :modules="modules">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Movimentações de Estoque</h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Histórico completo de todas as movimentações de estoque
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <Button variant="secondary" @click="goToCreate">
                        Nova Movimentação
                    </Button>
                    <Button variant="ghost" @click="goBack">
                        Voltar
                    </Button>
                </div>
            </div>

            <!-- Filtros -->
            <Card>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-4">
                    <Select
                        v-model="filters.tipo"
                        label="Tipo"
                        :options="tipoOptions"
                        option-value="value"
                        option-label="label"
                        placeholder="Todos os tipos"
                        @update:modelValue="handleFilterChange"
                    />
                    <Input
                        v-model="filters.data_inicio"
                        type="date"
                        label="Data Início"
                        @update:modelValue="handleFilterChange"
                    />
                    <Input
                        v-model="filters.data_fim"
                        type="date"
                        label="Data Fim"
                        @update:modelValue="handleFilterChange"
                    />
                    <div class="flex items-end">
                        <Button variant="ghost" @click="clearFilters" class="w-full">
                            Limpar Filtros
                        </Button>
                    </div>
                </div>
            </Card>

            <!-- DataTable -->
            <DataTable
                :columns="columns"
                :data="movimentacoes.data || []"
                :loading="loading"
                :pagination="movimentacoes"
                :actions="actions"
                :sort-field="filters.sort_field"
                :sort-direction="filters.sort_direction"
                @sort="handleSort"
                @page-change="handlePageChange"
                @action="handleAction"
            >
                <template #actions="{ row }">
                    <Button
                        variant="ghost"
                        size="sm"
                        @click="viewMovimentacao(row)"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </Button>
                </template>

                <template #cell.tipo="{ value }">
                    <span :class="getTipoClass(value)">
                        {{ getTipoLabel(value) }}
                    </span>
                </template>

                <template #cell.quantidade="{ value, row }">
                    {{ formatNumber(value) }} {{ row.produto?.unidade_medida || '' }}
                </template>

                <template #cell.produto="{ value }">
                    {{ value?.nome || '-' }}
                </template>

                <template #cell.usuario="{ value }">
                    {{ value?.name || '-' }}
                </template>

                <template #cell.created_at="{ value }">
                    {{ formatDateTime(value) }}
                </template>
            </DataTable>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/Authenticated.vue';
import { Card, DataTable, Button, Select, Input } from '@/Shared/Components';

const props = defineProps({
    movimentacoes: {
        type: Object,
        default: () => ({
            data: [],
            current_page: 1,
            last_page: 1,
            per_page: 15,
            total: 0,
        }),
    },
    filters: {
        type: Object,
        default: () => ({
            produto_id: null,
            tipo: '',
            data_inicio: '',
            data_fim: '',
        }),
    },
    tiposMovimentacao: {
        type: Object,
        required: true,
    },
    modules: {
        type: Array,
        default: () => [],
    },
});

const loading = ref(false);

const filters = ref({ ...props.filters });

const tipoOptions = computed(() => {
    const options = [
        { value: '', label: 'Todos os tipos' },
    ];
    Object.entries(props.tiposMovimentacao).forEach(([value, label]) => {
        options.push({ value, label });
    });
    return options;
});

const columns = [
    { key: 'created_at', label: 'Data/Hora', sortable: true },
    { key: 'produto', label: 'Produto', sortable: false },
    { key: 'tipo', label: 'Tipo', sortable: true },
    { key: 'quantidade', label: 'Quantidade', sortable: true },
    { key: 'estoque_anterior', label: 'Estoque Anterior', sortable: false },
    { key: 'estoque_posterior', label: 'Estoque Posterior', sortable: false },
    { key: 'usuario', label: 'Usuário', sortable: false },
];

const actions = [
    { key: 'view', label: 'Visualizar', variant: 'ghost' },
];

const handleFilterChange = () => {
    loading.value = true;
    router.get(
        '/estoque/movimentacoes',
        { ...filters.value, page: 1 },
        {
            preserveState: true,
            preserveScroll: true,
            only: ['movimentacoes', 'filters'],
            onFinish: () => {
                loading.value = false;
            },
        }
    );
};

const clearFilters = () => {
    filters.value = {
        produto_id: null,
        tipo: '',
        data_inicio: '',
        data_fim: '',
    };
    handleFilterChange();
};

const handleSort = ({ field, direction }) => {
    loading.value = true;
    router.get(
        '/estoque/movimentacoes',
        { ...filters.value, sort_field: field, sort_direction: direction },
        {
            preserveState: true,
            preserveScroll: true,
            only: ['movimentacoes', 'filters'],
            onFinish: () => {
                loading.value = false;
            },
        }
    );
};

const handlePageChange = (page) => {
    loading.value = true;
    router.get(
        '/estoque/movimentacoes',
        { ...filters.value, page },
        {
            preserveState: true,
            preserveScroll: true,
            only: ['movimentacoes', 'filters'],
            onFinish: () => {
                loading.value = false;
            },
        }
    );
};

const handleAction = ({ action, row }) => {
    switch (action) {
        case 'view':
            viewMovimentacao(row);
            break;
    }
};

const goBack = () => {
    router.visit('/estoque');
};

const goToCreate = () => {
    router.visit('/estoque/create');
};

const viewMovimentacao = (movimentacao) => {
    router.visit(`/estoque/movimentacoes/${movimentacao.id}`);
};

const formatNumber = (value) => {
    if (value === null || value === undefined) return '0';
    return parseFloat(value).toLocaleString('pt-BR', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 3,
    });
};

const formatDateTime = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleString('pt-BR');
};

const getTipoLabel = (tipo) => {
    return props.tiposMovimentacao[tipo] || tipo;
};

const getTipoClass = (tipo) => {
    const classes = {
        entrada: 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800',
        saida: 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800',
        ajuste: 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800',
        transferencia_entrada: 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800',
        transferencia_saida: 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800',
        perda: 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800',
        quebra: 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800',
    };
    return classes[tipo] || 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800';
};
</script>


