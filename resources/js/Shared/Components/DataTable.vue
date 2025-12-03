<template>
    <div class="bg-white shadow-sm rounded-lg overflow-hidden">
        <!-- Header com busca e ações -->
        <div class="p-4 border-b border-gray-200">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <!-- Busca -->
                <div class="flex-1 max-w-md">
                    <Input
                        v-model="localSearch"
                        type="text"
                        placeholder="Buscar..."
                        class="w-full"
                        @input="handleSearch"
                    >
                        <template #prefix>
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </template>
                    </Input>
                </div>

                <!-- Ações -->
                <div class="flex items-center gap-2">
                    <slot name="actions"></slot>
                </div>
            </div>
        </div>

        <!-- Tabela -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th
                            v-for="column in columns"
                            :key="column.key"
                            :class="[
                                'px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider',
                                column.sortable ? 'cursor-pointer hover:bg-gray-100' : '',
                            ]"
                            @click="column.sortable && handleSort(column.key)"
                        >
                            <div class="flex items-center gap-2">
                                <span>{{ column.label }}</span>
                                <span v-if="column.sortable" class="flex flex-col">
                                    <svg
                                        :class="[
                                            'h-3 w-3',
                                            sortField === column.key && sortDirection === 'asc' ? 'text-gray-900' : 'text-gray-400',
                                        ]"
                                        fill="currentColor"
                                        viewBox="0 0 20 20"
                                    >
                                        <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd" />
                                    </svg>
                                    <svg
                                        :class="[
                                            'h-3 w-3 -mt-1',
                                            sortField === column.key && sortDirection === 'desc' ? 'text-gray-900' : 'text-gray-400',
                                        ]"
                                        fill="currentColor"
                                        viewBox="0 0 20 20"
                                    >
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </span>
                            </div>
                        </th>
                        <th v-if="actions.length > 0" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Ações
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr v-if="loading" v-for="i in 5" :key="i" class="animate-pulse">
                        <td v-for="column in columns" :key="column.key" class="px-6 py-4 whitespace-nowrap">
                            <div class="h-4 bg-gray-200 rounded"></div>
                        </td>
                        <td v-if="actions.length > 0" class="px-6 py-4 whitespace-nowrap text-right">
                            <div class="h-4 bg-gray-200 rounded"></div>
                        </td>
                    </tr>
                    <tr v-else-if="data.length === 0">
                        <td :colspan="columns.length + (actions.length > 0 ? 1 : 0)" class="px-6 py-12 text-center">
                            <div class="text-gray-500">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <p class="mt-2 text-sm font-medium">Nenhum registro encontrado</p>
                            </div>
                        </td>
                    </tr>
                    <tr v-else v-for="(row, index) in data" :key="row.id || index" class="hover:bg-gray-50">
                        <td
                            v-for="column in columns"
                            :key="column.key"
                            class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"
                        >
                            <slot :name="`cell.${column.key}`" :row="row" :value="getNestedValue(row, column.key)">
                                {{ formatValue(getNestedValue(row, column.key), column) }}
                            </slot>
                        </td>
                        <td v-if="actions.length > 0" class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex items-center justify-end gap-2">
                                <slot name="actions" :row="row">
                                    <Button
                                        v-for="action in actions"
                                        :key="action.key"
                                        :variant="action.variant || 'ghost'"
                                        :size="action.size || 'sm'"
                                        @click="handleAction(action, row)"
                                    >
                                        {{ action.label }}
                                    </Button>
                                </slot>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Paginação -->
        <div v-if="pagination" class="px-4 py-3 border-t border-gray-200 sm:px-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="text-sm text-gray-700">
                    Mostrando
                    <span class="font-medium">{{ pagination.from || 0 }}</span>
                    até
                    <span class="font-medium">{{ pagination.to || 0 }}</span>
                    de
                    <span class="font-medium">{{ pagination.total || 0 }}</span>
                    resultados
                </div>
                <div class="flex items-center gap-2">
                    <Button
                        :disabled="!pagination.prev_page_url"
                        variant="ghost"
                        size="sm"
                        @click="$emit('page-change', pagination.current_page - 1)"
                    >
                        Anterior
                    </Button>
                    <span class="text-sm text-gray-700">
                        Página {{ pagination.current_page }} de {{ pagination.last_page }}
                    </span>
                    <Button
                        :disabled="!pagination.next_page_url"
                        variant="ghost"
                        size="sm"
                        @click="$emit('page-change', pagination.current_page + 1)"
                    >
                        Próxima
                    </Button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, watch } from 'vue';
import Button from './Button.vue';
import Input from './Input.vue';

const props = defineProps({
    columns: {
        type: Array,
        required: true,
    },
    data: {
        type: Array,
        default: () => [],
    },
    loading: {
        type: Boolean,
        default: false,
    },
    pagination: {
        type: Object,
        default: null,
    },
    actions: {
        type: Array,
        default: () => [],
    },
    search: {
        type: String,
        default: '',
    },
    sortField: {
        type: String,
        default: '',
    },
    sortDirection: {
        type: String,
        default: 'asc',
    },
});

const emit = defineEmits(['search', 'sort', 'page-change', 'action']);

const localSearch = ref(props.search);

const handleSearch = () => {
    emit('search', localSearch.value);
};

const handleSort = (field) => {
    const direction = props.sortField === field && props.sortDirection === 'asc' ? 'desc' : 'asc';
    emit('sort', { field, direction });
};

const handleAction = (action, row) => {
    emit('action', { action: action.key, row });
};

const getNestedValue = (obj, path) => {
    return path.split('.').reduce((current, prop) => current?.[prop], obj);
};

const formatValue = (value, column) => {
    if (value === null || value === undefined) return '-';
    
    if (column.format === 'date') {
        return new Date(value).toLocaleDateString('pt-BR');
    }
    
    if (column.format === 'datetime') {
        return new Date(value).toLocaleString('pt-BR');
    }
    
    if (column.format === 'currency') {
        return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(value);
    }
    
    if (column.format === 'boolean') {
        return value ? 'Sim' : 'Não';
    }
    
    return value;
};

watch(() => props.search, (newValue) => {
    localSearch.value = newValue;
});
</script>







