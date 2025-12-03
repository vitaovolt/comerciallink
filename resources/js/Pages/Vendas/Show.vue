<template>
    <AuthenticatedLayout :modules="modules">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-3">
                        <h1 class="text-2xl font-bold text-gray-900">Venda #{{ venda.id }}</h1>
                        <span
                            :class="[
                                'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                                getStatusClass(venda.status),
                            ]"
                        >
                            {{ getStatusLabel(venda.status) }}
                        </span>
                    </div>
                    <p class="mt-1 text-sm text-gray-500">
                        Realizada em {{ formatDateTime(venda.created_at) }}
                    </p>
                </div>
                <div class="flex gap-3">
                    <Button
                        v-if="venda.status !== 'cancelada'"
                        variant="danger"
                        @click="mostrarModalCancelamento"
                    >
                        Cancelar Venda
                    </Button>
                    <Button variant="ghost" @click="goBack">
                        Voltar
                    </Button>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <!-- Informações Principais -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Dados da Venda -->
                    <Card title="Informações da Venda">
                        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Cliente</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ venda.cliente?.nome || 'Cliente não informado' }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Tipo</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ venda.tipo === 'balcao' ? 'Balcão' : 'Delivery' }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Vendedor</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ venda.usuario?.name || '-' }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Data/Hora</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ formatDateTime(venda.created_at) }}
                                </dd>
                            </div>
                            <div v-if="venda.status === 'cancelada'">
                                <dt class="text-sm font-medium text-gray-500">Cancelado Por</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ venda.cancelado_por?.name || '-' }}
                                </dd>
                            </div>
                            <div v-if="venda.status === 'cancelada' && venda.cancelado_em">
                                <dt class="text-sm font-medium text-gray-500">Data do Cancelamento</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ formatDateTime(venda.cancelado_em) }}
                                </dd>
                            </div>
                        </dl>
                        <div v-if="venda.motivo_cancelamento" class="mt-4 p-3 bg-red-50 border border-red-200 rounded-md">
                            <dt class="text-sm font-medium text-red-800">Motivo do Cancelamento</dt>
                            <dd class="mt-1 text-sm text-red-700">{{ venda.motivo_cancelamento }}</dd>
                        </div>
                        <div v-if="venda.observacoes" class="mt-4">
                            <dt class="text-sm font-medium text-gray-500">Observações</dt>
                            <dd class="mt-1 text-sm text-gray-900 whitespace-pre-wrap">{{ venda.observacoes }}</dd>
                        </div>
                    </Card>

                    <!-- Itens da Venda -->
                    <Card title="Itens da Venda">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Produto
                                        </th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Quantidade
                                        </th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Preço Unit.
                                        </th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Subtotal
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="(item, index) in venda.itens" :key="index">
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ item.produto_nome }}
                                            </div>
                                            <div v-if="item.produto_codigo" class="text-xs text-gray-500">
                                                Código: {{ item.produto_codigo }}
                                            </div>
                                            <div v-if="item.observacoes" class="text-xs text-gray-500 mt-1">
                                                {{ item.observacoes }}
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-right text-sm text-gray-900">
                                            {{ item.quantidade }}
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-right text-sm text-gray-900">
                                            {{ formatCurrency(item.preco_unitario) }}
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-right text-sm font-medium text-gray-900">
                                            {{ formatCurrency(item.subtotal) }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </Card>
                </div>

                <!-- Resumo -->
                <div class="space-y-6">
                    <!-- Totais -->
                    <Card title="Resumo">
                        <dl class="space-y-3">
                            <div class="flex justify-between text-sm">
                                <dt class="text-gray-600">Subtotal:</dt>
                                <dd class="font-medium text-gray-900">{{ formatCurrency(venda.subtotal) }}</dd>
                            </div>
                            <div v-if="venda.desconto > 0" class="flex justify-between text-sm">
                                <dt class="text-gray-600">Desconto:</dt>
                                <dd class="font-medium text-red-600">- {{ formatCurrency(venda.desconto) }}</dd>
                            </div>
                            <div v-if="venda.taxa_entrega > 0" class="flex justify-between text-sm">
                                <dt class="text-gray-600">Taxa de Entrega:</dt>
                                <dd class="font-medium text-gray-900">{{ formatCurrency(venda.taxa_entrega) }}</dd>
                            </div>
                            <div class="flex justify-between pt-3 border-t border-gray-200">
                                <dt class="text-base font-medium text-gray-900">Total:</dt>
                                <dd class="text-xl font-bold text-blue-600">{{ formatCurrency(venda.total) }}</dd>
                            </div>
                        </dl>
                    </Card>

                    <!-- Pagamentos -->
                    <Card title="Pagamentos">
                        <div class="space-y-3">
                            <div
                                v-for="(pagamento, index) in venda.pagamentos"
                                :key="index"
                                class="p-3 border border-gray-200 rounded-lg"
                            >
                                <div class="flex justify-between items-start">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ getFormaPagamentoLabel(pagamento.forma_pagamento) }}
                                        </div>
                                        <div v-if="pagamento.parcelas > 1" class="text-xs text-gray-500">
                                            {{ pagamento.parcelas }}x
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ formatCurrency(pagamento.valor) }}
                                        </div>
                                        <div v-if="pagamento.troco > 0" class="text-xs text-green-600">
                                            Troco: {{ formatCurrency(pagamento.troco) }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </Card>
                </div>
            </div>

            <!-- Modal de Cancelamento -->
            <Modal
                v-model="showCancelModal"
                title="Cancelar Venda"
                max-width="md"
            >
                <div class="space-y-4">
                    <p class="text-sm text-gray-500">
                        Tem certeza que deseja cancelar a venda #{{ venda.id }}?
                    </p>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Motivo do Cancelamento <span class="text-red-500">*</span>
                        </label>
                        <textarea
                            v-model="motivoCancelamento"
                            rows="4"
                            class="w-full border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Digite o motivo do cancelamento..."
                            required
                        ></textarea>
                    </div>
                    <p class="text-sm text-red-600">
                        Esta ação não pode ser desfeita. O estoque será estornado automaticamente.
                    </p>
                </div>

                <template #footer>
                    <div class="flex justify-end gap-3">
                        <Button
                            variant="ghost"
                            @click="showCancelModal = false"
                        >
                            Cancelar
                        </Button>
                        <Button
                            variant="danger"
                            @click="confirmarCancelamento"
                            :disabled="!motivoCancelamento.trim()"
                        >
                            Confirmar Cancelamento
                        </Button>
                    </div>
                </template>
            </Modal>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { router, usePage, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/Authenticated.vue';
import Card from '@/Shared/Components/Card.vue';
import Button from '@/Shared/Components/Button.vue';
import Modal from '@/Shared/Components/Modal.vue';
import { useToast } from '@/Shared/Composables/useToast';

const page = usePage();
const { success, error } = useToast();

const props = defineProps({
    venda: {
        type: Object,
        required: true,
    },
});

const modules = computed(() => page.props.modules || []);

const showCancelModal = ref(false);
const motivoCancelamento = ref('');

const form = useForm({
    motivo: '',
});

const mostrarModalCancelamento = () => {
    motivoCancelamento.value = '';
    showCancelModal.value = true;
};

const confirmarCancelamento = () => {
    if (!motivoCancelamento.value.trim()) {
        error('Por favor, informe o motivo do cancelamento');
        return;
    }

    form.motivo = motivoCancelamento.value.trim();
    
    form.post(`/vendas/${props.venda.id}/cancelar`, {
        preserveScroll: true,
        onSuccess: () => {
            success('Venda cancelada com sucesso!');
            showCancelModal.value = false;
        },
        onError: () => {
            error('Erro ao cancelar venda');
        },
    });
};

const goBack = () => {
    router.visit('/vendas');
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

const getFormaPagamentoLabel = (forma) => {
    const labels = {
        dinheiro: 'Dinheiro',
        cartao_debito: 'Cartão de Débito',
        cartao_credito: 'Cartão de Crédito',
        pix: 'PIX',
        debito_conta: 'Débito em Conta',
    };
    return labels[forma] || forma;
};
</script>

