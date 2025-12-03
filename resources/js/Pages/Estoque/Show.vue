<template>
    <AuthenticatedLayout :modules="modules">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">{{ produto.nome }}</h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Detalhes do estoque e histórico de movimentações
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <Button variant="secondary" @click="goToMovimentacoes">
                        Ver Todas Movimentações
                    </Button>
                    <Button variant="ghost" @click="goBack">
                        Voltar
                    </Button>
                </div>
            </div>

            <!-- Informações do Produto -->
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <!-- Card de Estoque -->
                <Card>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Estoque Atual</h3>
                    <div class="space-y-4">
                        <div>
                            <p class="text-sm text-gray-500">Quantidade Atual</p>
                            <p class="text-2xl font-bold" :class="estoqueEstaBaixo ? 'text-red-600' : 'text-gray-900'">
                                {{ formatNumber(produto.estoque_atual) }} {{ produto.unidade_medida }}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Estoque Disponível</p>
                            <p class="text-xl font-semibold text-gray-900">
                                {{ formatNumber(estoqueDisponivel) }} {{ produto.unidade_medida }}
                            </p>
                        </div>
                        <div class="grid grid-cols-2 gap-4 pt-4 border-t">
                            <div>
                                <p class="text-sm text-gray-500">Mínimo</p>
                                <p class="text-lg font-medium text-gray-900">
                                    {{ formatNumber(produto.estoque_minimo) }} {{ produto.unidade_medida }}
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Máximo</p>
                                <p class="text-lg font-medium text-gray-900">
                                    {{ produto.estoque_maximo ? `${formatNumber(produto.estoque_maximo)} ${produto.unidade_medida}` : '-' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </Card>

                <!-- Card de Reservas Ativas -->
                <Card v-if="reservasAtivas && reservasAtivas.length > 0">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Reservas Ativas</h3>
                    <div class="space-y-2">
                        <div v-for="reserva in reservasAtivas" :key="reserva.id" class="p-3 bg-yellow-50 rounded-lg">
                            <p class="text-sm font-medium text-gray-900">
                                {{ formatNumber(reserva.quantidade) }} {{ produto.unidade_medida }}
                            </p>
                            <p class="text-xs text-gray-500 mt-1">
                                {{ reserva.origem_tipo }} #{{ reserva.origem_id }}
                            </p>
                        </div>
                    </div>
                </Card>

                <!-- Card de Informações -->
                <Card>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Informações</h3>
                    <div class="space-y-3">
                        <div>
                            <p class="text-sm text-gray-500">Código</p>
                            <p class="text-sm font-medium text-gray-900">{{ produto.codigo || '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Categoria</p>
                            <p class="text-sm font-medium text-gray-900">{{ produto.categoria?.nome || '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Controla Estoque</p>
                            <span :class="[
                                'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                                produto.controla_estoque ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'
                            ]">
                                {{ produto.controla_estoque ? 'Sim' : 'Não' }}
                            </span>
                        </div>
                    </div>
                </Card>
            </div>

            <!-- Histórico de Movimentações -->
            <Card>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Histórico de Movimentações</h3>
                    <Button variant="ghost" size="sm" @click="goToMovimentacoes">
                        Ver Todas
                    </Button>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Data
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Tipo
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Quantidade
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Estoque Anterior
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Estoque Posterior
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Usuário
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="movimentacao in movimentacoes" :key="movimentacao.id">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ formatDateTime(movimentacao.created_at) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span :class="[
                                        'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                                        getTipoClass(movimentacao.tipo)
                                    ]">
                                        {{ getTipoLabel(movimentacao.tipo) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ formatNumber(movimentacao.quantidade) }} {{ produto.unidade_medida }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ formatNumber(movimentacao.estoque_anterior) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">
                                    {{ formatNumber(movimentacao.estoque_posterior) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ movimentacao.usuario?.name || '-' }}
                                </td>
                            </tr>
                            <tr v-if="movimentacoes.length === 0">
                                <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">
                                    Nenhuma movimentação registrada
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </Card>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { computed } from 'vue';
import { router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/Authenticated.vue';
import { Card, Button } from '@/Shared/Components';

const props = defineProps({
    produto: {
        type: Object,
        required: true,
    },
    movimentacoes: {
        type: Array,
        default: () => [],
    },
    reservasAtivas: {
        type: Array,
        default: () => [],
    },
    estoqueDisponivel: {
        type: Number,
        default: 0,
    },
    modules: {
        type: Array,
        default: () => [],
    },
});

const estoqueEstaBaixo = computed(() => {
    return props.produto.estoque_atual <= props.produto.estoque_minimo;
});

const goBack = () => {
    router.visit('/estoque');
};

const goToMovimentacoes = () => {
    router.visit(`/estoque/movimentacoes?produto_id=${props.produto.id}`);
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
    const labels = {
        entrada: 'Entrada',
        saida: 'Saída',
        ajuste: 'Ajuste',
        transferencia_entrada: 'Transferência (Entrada)',
        transferencia_saida: 'Transferência (Saída)',
        perda: 'Perda',
        quebra: 'Quebra',
    };
    return labels[tipo] || tipo;
};

const getTipoClass = (tipo) => {
    const classes = {
        entrada: 'bg-green-100 text-green-800',
        saida: 'bg-red-100 text-red-800',
        ajuste: 'bg-blue-100 text-blue-800',
        transferencia_entrada: 'bg-purple-100 text-purple-800',
        transferencia_saida: 'bg-orange-100 text-orange-800',
        perda: 'bg-gray-100 text-gray-800',
        quebra: 'bg-gray-100 text-gray-800',
    };
    return classes[tipo] || 'bg-gray-100 text-gray-800';
};
</script>


