<template>
    <AuthenticatedLayout :modules="modules">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-3">
                        <h1 class="text-2xl font-bold text-gray-900">{{ produto.nome }}</h1>
                        <span
                            :class="[
                                'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                                produto.ativo ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800',
                            ]"
                        >
                            {{ produto.ativo ? 'Ativo' : 'Inativo' }}
                        </span>
                        <span
                            v-if="produto.destaque"
                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800"
                        >
                            Destaque
                        </span>
                    </div>
                    <p class="mt-1 text-sm text-gray-500">
                        ID: {{ produto.id }} | Cadastrado em {{ formatDate(produto.created_at) }}
                    </p>
                </div>
                <div class="flex gap-3">
                    <Button variant="ghost" @click="editProduto">
                        Editar
                    </Button>
                    <Button variant="ghost" @click="goBack">
                        Voltar
                    </Button>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <!-- Informações Principais -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Dados Básicos -->
                    <Card title="Dados Básicos">
                        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Nome</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ produto.nome || '-' }}</dd>
                            </div>
                            <div v-if="produto.codigo">
                                <dt class="text-sm font-medium text-gray-500">Código</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ produto.codigo }}</dd>
                            </div>
                            <div v-if="produto.codigo_barras">
                                <dt class="text-sm font-medium text-gray-500">Código de Barras</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ produto.codigo_barras }}</dd>
                            </div>
                            <div v-if="produto.categoria">
                                <dt class="text-sm font-medium text-gray-500">Categoria</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ produto.categoria.nome }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Unidade de Medida</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ produto.unidade_medida || 'UN' }}</dd>
                            </div>
                            <div v-if="produto.marca">
                                <dt class="text-sm font-medium text-gray-500">Marca</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ produto.marca }}</dd>
                            </div>
                            <div v-if="produto.modelo">
                                <dt class="text-sm font-medium text-gray-500">Modelo</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ produto.modelo }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Tipo</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ produto.tipo_produto || 'PRODUTO' }}</dd>
                            </div>
                        </dl>
                        <div v-if="produto.descricao" class="mt-4">
                            <dt class="text-sm font-medium text-gray-500">Descrição</dt>
                            <dd class="mt-1 text-sm text-gray-900 whitespace-pre-wrap">{{ produto.descricao }}</dd>
                        </div>
                    </Card>

                    <!-- Preços -->
                    <Card title="Preços">
                        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Preço de Custo</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ formatCurrency(produto.preco_custo) }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Preço de Venda</dt>
                                <dd class="mt-1 text-lg font-semibold text-gray-900">{{ formatCurrency(produto.preco_venda) }}</dd>
                            </div>
                            <div v-if="produto.preco_promocional">
                                <dt class="text-sm font-medium text-gray-500">Preço Promocional</dt>
                                <dd class="mt-1 text-lg font-semibold text-red-600">{{ formatCurrency(produto.preco_promocional) }}</dd>
                            </div>
                            <div v-if="produto.promocao_inicio && produto.promocao_fim" class="sm:col-span-3">
                                <dt class="text-sm font-medium text-gray-500">Período de Promoção</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ formatDate(produto.promocao_inicio) }} até {{ formatDate(produto.promocao_fim) }}
                                </dd>
                            </div>
                        </dl>
                    </Card>

                    <!-- Estoque -->
                    <Card v-if="produto.controla_estoque" title="Controle de Estoque">
                        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Estoque Atual</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ formatNumber(produto.estoque_atual) }} {{ produto.unidade_medida || 'UN' }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Estoque Mínimo</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ formatNumber(produto.estoque_minimo) }} {{ produto.unidade_medida || 'UN' }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Estoque Máximo</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ produto.estoque_maximo ? formatNumber(produto.estoque_maximo) + ' ' + (produto.unidade_medida || 'UN') : '-' }}
                                </dd>
                            </div>
                            <div v-if="produto.estoque_atual <= produto.estoque_minimo" class="sm:col-span-3">
                                <div class="mt-2 p-3 bg-yellow-50 border border-yellow-200 rounded-md">
                                    <p class="text-sm text-yellow-800">
                                        ⚠️ Atenção: Estoque abaixo do mínimo!
                                    </p>
                                </div>
                            </div>
                        </dl>
                    </Card>

                    <!-- Campos Fiscais -->
                    <Card v-if="produto.ncm || produto.cfop || produto.origem" title="Informações Fiscais">
                        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div v-if="produto.ncm">
                                <dt class="text-sm font-medium text-gray-500">NCM</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ produto.ncm }}</dd>
                            </div>
                            <div v-if="produto.cest">
                                <dt class="text-sm font-medium text-gray-500">CEST</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ produto.cest }}</dd>
                            </div>
                            <div v-if="produto.cfop">
                                <dt class="text-sm font-medium text-gray-500">CFOP</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ produto.cfop }}</dd>
                            </div>
                            <div v-if="produto.origem !== null && produto.origem !== undefined">
                                <dt class="text-sm font-medium text-gray-500">Origem</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ getOrigemLabel(produto.origem) }}</dd>
                            </div>
                            <div v-if="produto.cst_icms">
                                <dt class="text-sm font-medium text-gray-500">CST ICMS</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ produto.cst_icms }}</dd>
                            </div>
                            <div v-if="produto.aliquota_icms">
                                <dt class="text-sm font-medium text-gray-500">Alíquota ICMS</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ produto.aliquota_icms }}%</dd>
                            </div>
                            <div v-if="produto.cst_ipi">
                                <dt class="text-sm font-medium text-gray-500">CST IPI</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ produto.cst_ipi }}</dd>
                            </div>
                            <div v-if="produto.aliquota_ipi">
                                <dt class="text-sm font-medium text-gray-500">Alíquota IPI</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ produto.aliquota_ipi }}%</dd>
                            </div>
                            <div v-if="produto.cst_pis">
                                <dt class="text-sm font-medium text-gray-500">CST PIS</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ produto.cst_pis }}</dd>
                            </div>
                            <div v-if="produto.aliquota_pis">
                                <dt class="text-sm font-medium text-gray-500">Alíquota PIS</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ produto.aliquota_pis }}%</dd>
                            </div>
                            <div v-if="produto.cst_cofins">
                                <dt class="text-sm font-medium text-gray-500">CST COFINS</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ produto.cst_cofins }}</dd>
                            </div>
                            <div v-if="produto.aliquota_cofins">
                                <dt class="text-sm font-medium text-gray-500">Alíquota COFINS</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ produto.aliquota_cofins }}%</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Tributado</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    <span
                                        :class="[
                                            'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                                            produto.tributado ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800',
                                        ]"
                                    >
                                        {{ produto.tributado ? 'Sim' : 'Não' }}
                                    </span>
                                </dd>
                            </div>
                        </dl>
                    </Card>

                    <!-- Dimensões -->
                    <Card v-if="produto.peso_gramas || produto.largura_cm || produto.altura_cm || produto.comprimento_cm" title="Dimensões e Peso">
                        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-4">
                            <div v-if="produto.peso_gramas">
                                <dt class="text-sm font-medium text-gray-500">Peso</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ formatWeight(produto.peso_gramas) }}</dd>
                            </div>
                            <div v-if="produto.largura_cm">
                                <dt class="text-sm font-medium text-gray-500">Largura</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ produto.largura_cm }} cm</dd>
                            </div>
                            <div v-if="produto.altura_cm">
                                <dt class="text-sm font-medium text-gray-500">Altura</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ produto.altura_cm }} cm</dd>
                            </div>
                            <div v-if="produto.comprimento_cm">
                                <dt class="text-sm font-medium text-gray-500">Comprimento</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ produto.comprimento_cm }} cm</dd>
                            </div>
                        </dl>
                    </Card>

                    <!-- Observações -->
                    <Card v-if="produto.observacoes" title="Observações">
                        <p class="text-sm text-gray-900 whitespace-pre-wrap">{{ produto.observacoes }}</p>
                    </Card>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Status e Informações -->
                    <Card title="Informações">
                        <dl class="space-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Status</dt>
                                <dd class="mt-1">
                                    <span
                                        :class="[
                                            'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                                            produto.ativo ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800',
                                        ]"
                                    >
                                        {{ produto.ativo ? 'Ativo' : 'Inativo' }}
                                    </span>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Controle de Estoque</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ produto.controla_estoque ? 'Sim' : 'Não' }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Cadastrado em</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ formatDate(produto.created_at) }}</dd>
                            </div>
                            <div v-if="produto.updated_at !== produto.created_at">
                                <dt class="text-sm font-medium text-gray-500">Última atualização</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ formatDate(produto.updated_at) }}</dd>
                            </div>
                        </dl>
                    </Card>

                    <!-- Ações -->
                    <Card title="Ações">
                        <div class="space-y-2">
                            <Button
                                variant="primary"
                                class="w-full"
                                @click="editProduto"
                            >
                                Editar Produto
                            </Button>
                            <Button
                                variant="danger"
                                class="w-full"
                                @click="confirmDelete"
                            >
                                Excluir Produto
                            </Button>
                        </div>
                    </Card>
                </div>
            </div>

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
                            "{{ produto.nome }}"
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
                            @click="executeDelete"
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
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/Authenticated.vue';
import { Button, Card, Modal } from '@/Shared/Components';
import { useToast } from '@/Shared/Composables/useToast';

const props = defineProps({
    produto: {
        type: Object,
        required: true,
    },
    modules: {
        type: Array,
        default: () => [],
    },
});

const { success, error } = useToast();

const origemLabels = {
    0: '0 - Nacional',
    1: '1 - Estrangeira - Importação direta',
    2: '2 - Estrangeira - Adquirida no mercado interno',
    3: '3 - Nacional - Mercadoria com mais de 40% de conteúdo estrangeiro',
    4: '4 - Nacional - Produção em conformidade com processos básicos',
    5: '5 - Nacional - Mercadoria com menos de 40% de conteúdo estrangeiro',
    6: '6 - Estrangeira - Importação direta sem similar nacional',
    7: '7 - Estrangeira - Adquirida no mercado interno sem similar nacional',
    8: '8 - Nacional - Mercadoria com benefício de redução do IPI',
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

const formatWeight = (gramas) => {
    if (!gramas) return '-';
    if (gramas >= 1000) {
        return `${(gramas / 1000).toFixed(2)} kg`;
    }
    return `${gramas} g`;
};

const formatDate = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleDateString('pt-BR', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const getOrigemLabel = (origem) => {
    return origemLabels[origem] || origem;
};

const editProduto = () => {
    router.visit(`/produtos/${props.produto.id}/edit`);
};

const showDeleteModal = ref(false);

const confirmDelete = () => {
    showDeleteModal.value = true;
};

const executeDelete = () => {
    router.delete(`/produtos/${props.produto.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            success('Produto excluído com sucesso!');
            router.visit('/produtos');
        },
        onError: () => {
            error('Erro ao excluir produto. Tente novamente.');
            showDeleteModal.value = false;
        },
    });
};

const cancelDelete = () => {
    showDeleteModal.value = false;
};

const goBack = () => {
    router.visit('/produtos');
};
</script>



