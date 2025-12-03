<template>
    <AuthenticatedLayout :modules="modules">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Detalhes da Movimentação</h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Informações completas da movimentação de estoque
                    </p>
                </div>
                <Button variant="ghost" @click="goBack">
                    Voltar
                </Button>
            </div>

            <!-- Informações da Movimentação -->
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <!-- Card Principal -->
                <Card>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Informações da Movimentação</h3>
                    <div class="space-y-4">
                        <div>
                            <p class="text-sm text-gray-500">Tipo</p>
                            <span :class="getTipoClass(movimentacao.tipo)" class="mt-1 inline-block">
                                {{ getTipoLabel(movimentacao.tipo) }}
                            </span>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Quantidade</p>
                            <p class="text-xl font-semibold text-gray-900">
                                {{ formatNumber(movimentacao.quantidade) }} {{ movimentacao.produto?.unidade_medida || '' }}
                            </p>
                        </div>
                        <div v-if="movimentacao.valor_unitario">
                            <p class="text-sm text-gray-500">Valor Unitário</p>
                            <p class="text-lg font-medium text-gray-900">
                                {{ formatCurrency(movimentacao.valor_unitario) }}
                            </p>
                        </div>
                        <div v-if="movimentacao.observacoes">
                            <p class="text-sm text-gray-500">Observações</p>
                            <p class="text-sm text-gray-900 mt-1">
                                {{ movimentacao.observacoes }}
                            </p>
                        </div>
                    </div>
                </Card>

                <!-- Card de Estoque -->
                <Card>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Variação de Estoque</h3>
                    <div class="space-y-4">
                        <div>
                            <p class="text-sm text-gray-500">Estoque Anterior</p>
                            <p class="text-xl font-semibold text-gray-900">
                                {{ formatNumber(movimentacao.estoque_anterior) }} {{ movimentacao.produto?.unidade_medida || '' }}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Estoque Posterior</p>
                            <p class="text-xl font-semibold text-gray-900">
                                {{ formatNumber(movimentacao.estoque_posterior) }} {{ movimentacao.produto?.unidade_medida || '' }}
                            </p>
                        </div>
                        <div class="pt-4 border-t">
                            <p class="text-sm text-gray-500">Variação</p>
                            <p class="text-lg font-medium" :class="getVariacaoClass()">
                                {{ getVariacaoSinal() }}{{ formatNumber(Math.abs(movimentacao.estoque_posterior - movimentacao.estoque_anterior)) }}
                                {{ movimentacao.produto?.unidade_medida || '' }}
                            </p>
                        </div>
                    </div>
                </Card>

                <!-- Card do Produto -->
                <Card>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Produto</h3>
                    <div class="space-y-3">
                        <div>
                            <p class="text-sm text-gray-500">Nome</p>
                            <p class="text-sm font-medium text-gray-900">{{ movimentacao.produto?.nome || '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Código</p>
                            <p class="text-sm font-medium text-gray-900">{{ movimentacao.produto?.codigo || '-' }}</p>
                        </div>
                        <Button variant="ghost" size="sm" @click="viewProduto">
                            Ver Detalhes do Produto
                        </Button>
                    </div>
                </Card>

                <!-- Card de Informações Adicionais -->
                <Card>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Informações Adicionais</h3>
                    <div class="space-y-3">
                        <div>
                            <p class="text-sm text-gray-500">Data/Hora</p>
                            <p class="text-sm font-medium text-gray-900">
                                {{ formatDateTime(movimentacao.created_at) }}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Usuário</p>
                            <p class="text-sm font-medium text-gray-900">
                                {{ movimentacao.usuario?.name || '-' }}
                            </p>
                        </div>
                        <div v-if="movimentacao.origem">
                            <p class="text-sm text-gray-500">Origem</p>
                            <p class="text-sm font-medium text-gray-900">
                                {{ movimentacao.origem }}
                                <span v-if="movimentacao.origem_id"> #{{ movimentacao.origem_id }}</span>
                            </p>
                        </div>
                    </div>
                </Card>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { computed } from 'vue';
import { router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/Authenticated.vue';
import { Card, Button } from '@/Shared/Components';

const props = defineProps({
    movimentacao: {
        type: Object,
        required: true,
    },
    tiposMovimentacao: {
        type: Object,
        default: () => ({}),
    },
    modules: {
        type: Array,
        default: () => [],
    },
});

const goBack = () => {
    router.visit('/estoque/movimentacoes');
};

const viewProduto = () => {
    if (props.movimentacao.produto?.id) {
        router.visit(`/estoque/${props.movimentacao.produto.id}`);
    }
};

const formatNumber = (value) => {
    if (value === null || value === undefined) return '0';
    return parseFloat(value).toLocaleString('pt-BR', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 3,
    });
};

const formatCurrency = (value) => {
    if (value === null || value === undefined) return 'R$ 0,00';
    return new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL',
    }).format(value);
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

const getVariacaoSinal = () => {
    const variacao = props.movimentacao.estoque_posterior - props.movimentacao.estoque_anterior;
    return variacao >= 0 ? '+' : '-';
};

const getVariacaoClass = () => {
    const variacao = props.movimentacao.estoque_posterior - props.movimentacao.estoque_anterior;
    return variacao >= 0 ? 'text-green-600' : 'text-red-600';
};
</script>


