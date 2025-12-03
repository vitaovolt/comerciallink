<template>
    <AuthenticatedLayout :modules="modules">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Histórico de Vendas</h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Visualize todas as vendas realizadas
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <Button @click="irParaPDV" variant="primary">
                        <svg class="mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        Nova Venda
                    </Button>
                </div>
            </div>

            <!-- Filtros -->
            <Card>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <Select
                            v-model="filters.status"
                            :options="statusOptions"
                            option-value="value"
                            option-label="label"
                            placeholder="Todos"
                            @update:modelValue="aplicarFiltros"
                        />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tipo</label>
                        <Select
                            v-model="filters.tipo"
                            :options="tipoOptions"
                            option-value="value"
                            option-label="label"
                            placeholder="Todos"
                            @update:modelValue="aplicarFiltros"
                        />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Data Início</label>
                        <Input
                            v-model="filters.data_inicio"
                            type="date"
                            @change="aplicarFiltros"
                        />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Data Fim</label>
                        <Input
                            v-model="filters.data_fim"
                            type="date"
                            @change="aplicarFiltros"
                        />
                    </div>
                </div>
            </Card>

            <!-- DataTable -->
            <DataTable
                :columns="columns"
                :data="vendas.data || []"
                :loading="loading"
                :pagination="vendas"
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
                        @click="viewVenda(row)"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </Button>
                </template>

                <template #cell.status="{ value }">
                    <span
                        :class="[
                            'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                            getStatusClass(value),
                        ]"
                    >
                        {{ getStatusLabel(value) }}
                    </span>
                </template>

                <template #cell.tipo="{ value }">
                    <span class="text-sm text-gray-600">
                        {{ value === 'balcao' ? 'Balcão' : 'Delivery' }}
                    </span>
                </template>

                <template #cell.cliente="{ row }">
                    <span class="text-sm text-gray-900">
                        {{ row.cliente?.nome || 'Cliente não informado' }}
                    </span>
                </template>

                <template #cell.total="{ value }">
                    <span class="font-medium text-gray-900">
                        {{ formatCurrency(value) }}
                    </span>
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
import { router, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/Authenticated.vue';
import Card from '@/Shared/Components/Card.vue';
import DataTable from '@/Shared/Components/DataTable.vue';
import Button from '@/Shared/Components/Button.vue';
import Input from '@/Shared/Components/Input.vue';
import Select from '@/Shared/Components/Select.vue';

const page = usePage();
const props = defineProps({
    vendas: {
        type: Object,
        default: () => ({}),
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
});

const modules = computed(() => page.props.modules || []);

const loading = ref(false);
const filters = ref({
    search: props.filters.search || '',
    status: props.filters.status || '',
    tipo: props.filters.tipo || '',
    data_inicio: props.filters.data_inicio || '',
    data_fim: props.filters.data_fim || '',
    sort_field: props.filters.sort_field || 'created_at',
    sort_direction: props.filters.sort_direction || 'desc',
});

// Opções de filtros
const statusOptions = [
    { value: '', label: 'Todos' },
    { value: 'pendente', label: 'Pendente' },
    { value: 'finalizada', label: 'Finalizada' },
    { value: 'cancelada', label: 'Cancelada' },
];

const tipoOptions = [
    { value: '', label: 'Todos' },
    { value: 'balcao', label: 'Balcão' },
    { value: 'delivery', label: 'Delivery' },
];

// Colunas da tabela
const columns = [
    { key: 'id', label: 'ID', sortable: true },
    { key: 'status', label: 'Status', sortable: true },
    { key: 'tipo', label: 'Tipo', sortable: true },
    { key: 'cliente', label: 'Cliente', sortable: false },
    { key: 'total', label: 'Total', sortable: true },
    { key: 'created_at', label: 'Data/Hora', sortable: true },
];

const actions = [
    { key: 'view', label: 'Visualizar', icon: 'eye' },
];

// Métodos
const handleSearch = (search) => {
    filters.value.search = search;
    aplicarFiltros();
};

const handleSort = ({ field, direction }) => {
    filters.value.sort_field = field;
    filters.value.sort_direction = direction;
    aplicarFiltros();
};

const handlePageChange = (page) => {
    loading.value = true;
    router.get(
        '/vendas',
        { ...filters.value, page },
        {
            preserveState: true,
            preserveScroll: true,
            only: ['vendas', 'filters'],
            onFinish: () => {
                loading.value = false;
            },
        }
    );
};

const aplicarFiltros = () => {
    loading.value = true;
    router.get(
        '/vendas',
        { ...filters.value, page: 1 },
        {
            preserveState: true,
            preserveScroll: true,
            only: ['vendas', 'filters'],
            onFinish: () => {
                loading.value = false;
            },
        }
    );
};

const handleAction = ({ action, row }) => {
    if (action === 'view') {
        viewVenda(row);
    }
};

const viewVenda = (venda) => {
    router.visit(`/vendas/${venda.id}`);
};

const irParaPDV = () => {
    router.visit('/pdv');
};

// Formatação
const formatCurrency = (value) => {
    return new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL',
    }).format(value || 0);
};

const formatDateTime = (value) => {
    if (!value) return '-';
    const date = new Date(value);
    return new Intl.DateTimeFormat('pt-BR', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    }).format(date);
};

const getStatusLabel = (status) => {
    const labels = {
        pendente: 'Pendente',
        finalizada: 'Finalizada',
        cancelada: 'Cancelada',
    };
    return labels[status] || status;
};

const getStatusClass = (status) => {
    const classes = {
        pendente: 'bg-yellow-100 text-yellow-800',
        finalizada: 'bg-green-100 text-green-800',
        cancelada: 'bg-red-100 text-red-800',
    };
    return classes[status] || 'bg-gray-100 text-gray-800';
};
</script>


