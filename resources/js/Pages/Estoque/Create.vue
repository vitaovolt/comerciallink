<template>
    <AuthenticatedLayout :modules="modules">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Nova Movimentação de Estoque</h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Registre uma entrada, saída ou ajuste de estoque
                    </p>
                </div>
                <Button variant="ghost" @click="goBack">
                    Voltar
                </Button>
            </div>

            <!-- Formulário -->
            <Card>
                <form @submit.prevent="submit" class="space-y-6">
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <!-- Produto -->
                        <div class="sm:col-span-2">
                            <Select
                                v-model="form.produto_id"
                                label="Produto"
                                :options="produtos"
                                option-value="id"
                                option-label="nome"
                                placeholder="Selecione um produto"
                                :error="form.errors.produto_id"
                                required
                                searchable
                                @update:modelValue="handleProdutoChange"
                            />
                            <p v-if="produtoSelecionado" class="mt-2 text-sm text-gray-600">
                                Estoque atual: <span class="font-semibold">{{ formatNumber(produtoSelecionado.estoque_atual) }} {{ produtoSelecionado.unidade_medida }}</span>
                            </p>
                        </div>

                        <!-- Tipo de Movimentação -->
                        <div class="sm:col-span-2">
                            <Select
                                v-model="form.tipo"
                                label="Tipo de Movimentação"
                                :options="tiposMovimentacao"
                                option-value="value"
                                option-label="label"
                                placeholder="Selecione o tipo"
                                :error="form.errors.tipo"
                                required
                                @update:modelValue="handleTipoChange"
                            />
                        </div>

                        <!-- Quantidade -->
                        <Input
                            v-model="form.quantidade"
                            type="number"
                            label="Quantidade"
                            placeholder="0.000"
                            step="0.001"
                            min="0.001"
                            :error="form.errors.quantidade"
                            required
                        />

                        <!-- Valor Unitário (opcional) -->
                        <Input
                            v-model="form.valor_unitario"
                            type="number"
                            label="Valor Unitário (R$)"
                            placeholder="0.00"
                            step="0.01"
                            min="0"
                            :error="form.errors.valor_unitario"
                        />

                        <!-- Observações -->
                        <div class="sm:col-span-2">
                            <Textarea
                                v-model="form.observacoes"
                                label="Observações"
                                :rows="3"
                                placeholder="Informações adicionais sobre a movimentação"
                                :error="form.errors.observacoes"
                            />
                        </div>
                    </div>

                    <!-- Botões -->
                    <div class="flex justify-end gap-3 pt-4 border-t">
                        <Button
                            type="button"
                            variant="ghost"
                            @click="goBack"
                        >
                            Cancelar
                        </Button>
                        <Button
                            type="submit"
                            variant="primary"
                            :loading="form.processing"
                        >
                            Registrar Movimentação
                        </Button>
                    </div>
                </form>
            </Card>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/Authenticated.vue';
import { Card, Input, Select, Textarea, Button } from '@/Shared/Components';
import { useToast } from '@/Shared/Composables/useToast';

const { success, error } = useToast();

const props = defineProps({
    produto: {
        type: Object,
        default: null,
    },
    produtos: {
        type: Array,
        default: () => [],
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

const form = useForm({
    produto_id: props.produto?.id || null,
    tipo: '',
    quantidade: '',
    valor_unitario: '',
    origem: null,
    origem_id: null,
    destino: null,
    destino_id: null,
    observacoes: '',
});

const produtos = computed(() => props.produtos || []);
const produtoSelecionado = ref(props.produto || null);

const tiposMovimentacao = computed(() => {
    return Object.entries(props.tiposMovimentacao).map(([value, label]) => ({
        value,
        label,
    }));
});

const handleProdutoChange = (produtoId) => {
    produtoSelecionado.value = produtos.value.find(p => p.id === produtoId) || null;
    if (produtoSelecionado.value) {
        form.produto_id = produtoId;
    }
};

const handleTipoChange = (tipo) => {
    // Lógica adicional se necessário
};

const submit = () => {
    form.post('/estoque', {
        preserveScroll: true,
        onSuccess: () => {
            success('Movimentação registrada com sucesso!');
        },
        onError: () => {
            error('Erro ao registrar movimentação. Verifique os dados e tente novamente.');
        },
    });
};

const goBack = () => {
    router.visit('/estoque');
};

const formatNumber = (value) => {
    if (value === null || value === undefined) return '0';
    return parseFloat(value).toLocaleString('pt-BR', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 3,
    });
};
</script>

