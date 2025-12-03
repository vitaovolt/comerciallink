<template>
    <AuthenticatedLayout :modules="modules">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Controle de Estoque</h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Gerencie o estoque dos seus produtos
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <Button @click="goToMovimentacoes" variant="secondary">
                        <svg class="mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Movimentações
                    </Button>
                    <Button @click="goToCreate" variant="primary">
                        <svg class="mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Nova Movimentação
                    </Button>
                </div>
            </div>

            <!-- Alertas de Estoque Baixo -->
            <div v-if="produtosEstoqueBaixo && produtosEstoqueBaixo.length > 0" class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <div class="flex items-start">
                    <svg class="h-5 w-5 text-yellow-600 mt-0.5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <div class="flex-1">
                        <h3 class="text-sm font-medium text-yellow-800">
                            Atenção: {{ produtosEstoqueBaixo.length }} produto(s) com estoque baixo
                        </h3>
                        <div class="mt-2 text-sm text-yellow-700">
                            <ul class="list-disc list-inside space-y-1">
                                <li v-for="produto in produtosEstoqueBaixo.slice(0, 5)" :key="produto.id">
                                    {{ produto.nome }} - Estoque: {{ formatNumber(produto.estoque_atual) }} {{ produto.unidade_medida }} (Mínimo: {{ formatNumber(produto.estoque_minimo) }})
                                </li>
                            </ul>
                        </div>
                    </div>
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
                </template>

                <template #cell.estoque_atual="{ row }">
                    <div class="flex items-center gap-2">
                        <span :class="[
                            'font-medium',
                            row.estoque_atual <= row.estoque_minimo ? 'text-red-600' : 'text-gray-900'
                        ]">
                            {{ formatNumber(row.estoque_atual) }} {{ row.unidade_medida }}
                        </span>
                        <span v-if="row.estoque_atual <= row.estoque_minimo" class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">
                            Baixo
                        </span>
                    </div>
                </template>

                <template #cell.estoque_minimo="{ value, row }">
                    {{ formatNumber(value) }} {{ row.unidade_medida }}
                </template>

                <template #cell.estoque_maximo="{ value, row }">
                    {{ value ? `${formatNumber(value)} ${row.unidade_medida}` : '-' }}
                </template>
            </DataTable>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/Authenticated.vue';
import { DataTable, Button } from '@/Shared/Components';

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
    filters: {
        type: Object,
        default: () => ({
            search: '',
            estoque_baixo: false,
            sort_field: 'nome',
            sort_direction: 'asc',
        }),
    },
    produtosEstoqueBaixo: {
        type: Array,
        default: () => [],
    },
    modules: {
        type: Array,
        default: () => [],
    },
});

const loading = ref(false);

const columns = [
    { key: 'nome', label: 'Produto', sortable: true },
    { key: 'codigo', label: 'Código', sortable: true },
    { key: 'estoque_atual', label: 'Estoque Atual', sortable: true },
    { key: 'estoque_minimo', label: 'Estoque Mínimo', sortable: true },
    { key: 'estoque_maximo', label: 'Estoque Máximo', sortable: true },
    { key: 'unidade_medida', label: 'Unidade', sortable: false },
];

const actions = [
    { key: 'view', label: 'Visualizar', variant: 'ghost' },
];

const handleSearch = (search) => {
    loading.value = true;
    router.get(
        '/estoque',
        { ...props.filters, search, page: 1 },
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
        '/estoque',
        { ...props.filters, sort_field: field, sort_direction: direction },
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
        '/estoque',
        { ...props.filters, page },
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
    }
};

const goToCreate = () => {
    router.visit('/estoque/create');
};

const goToMovimentacoes = () => {
    router.visit('/estoque/movimentacoes');
};

const viewProduto = (produto) => {
    router.visit(`/estoque/${produto.id}`);
};

const formatNumber = (value) => {
    if (value === null || value === undefined) return '0';
    return parseFloat(value).toLocaleString('pt-BR', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 3,
    });
};
</script>


