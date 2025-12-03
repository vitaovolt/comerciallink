<template>
    <AuthenticatedLayout :modules="modules">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Editar Produto</h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Edite as informações do produto
                    </p>
                </div>
                <div class="flex gap-3">
                    <Button variant="ghost" @click="viewProduto">
                        Visualizar
                    </Button>
                    <Button variant="ghost" @click="goBack">
                        Voltar
                    </Button>
                </div>
            </div>

            <!-- Formulário -->
            <Card>
                <form @submit.prevent="submit" class="space-y-8">
                    <!-- Dados Básicos -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Dados Básicos</h3>
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <Input
                                    v-model="form.nome"
                                    label="Nome do Produto"
                                    placeholder="Digite o nome do produto"
                                    :error="form.errors.nome"
                                    required
                                />
                            </div>

                            <div class="sm:col-span-2">
                                <Textarea
                                    v-model="form.descricao"
                                    label="Descrição"
                                    placeholder="Descrição detalhada do produto"
                                    :rows="3"
                                    :error="form.errors.descricao"
                                />
                            </div>

                            <Select
                                v-model="form.categoria_id"
                                label="Categoria"
                                placeholder="Selecione uma categoria"
                                :options="categoriaOptions"
                                option-value="id"
                                option-label="nome"
                                :error="form.errors.categoria_id"
                            />

                            <Input
                                v-model="form.codigo"
                                label="Código"
                                placeholder="Código interno do produto"
                                :error="form.errors.codigo"
                            />

                            <Input
                                v-model="form.codigo_barras"
                                label="Código de Barras"
                                placeholder="0000000000000"
                                :error="form.errors.codigo_barras"
                                maxlength="50"
                            />

                            <Select
                                v-model="form.unidade_medida"
                                label="Unidade de Medida"
                                placeholder="Selecione a unidade"
                                :options="unidadeMedidaOptions"
                                option-value="value"
                                option-label="label"
                                :error="form.errors.unidade_medida"
                            />

                            <Input
                                v-model="form.marca"
                                label="Marca"
                                placeholder="Marca do produto"
                                :error="form.errors.marca"
                            />

                            <Input
                                v-model="form.modelo"
                                label="Modelo"
                                placeholder="Modelo do produto"
                                :error="form.errors.modelo"
                            />
                        </div>
                    </div>

                    <!-- Preços -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Preços</h3>
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                            <Input
                                v-model="form.preco_custo"
                                type="number"
                                step="0.01"
                                min="0"
                                label="Preço de Custo"
                                placeholder="0.00"
                                :error="form.errors.preco_custo"
                            />

                            <Input
                                v-model="form.preco_venda"
                                type="number"
                                step="0.01"
                                min="0"
                                label="Preço de Venda"
                                placeholder="0.00"
                                :error="form.errors.preco_venda"
                                required
                            />

                            <Input
                                v-model="form.preco_promocional"
                                type="number"
                                step="0.01"
                                min="0"
                                label="Preço Promocional"
                                placeholder="0.00"
                                :error="form.errors.preco_promocional"
                            />

                            <Input
                                v-model="form.promocao_inicio"
                                type="date"
                                label="Início da Promoção"
                                :error="form.errors.promocao_inicio"
                            />

                            <Input
                                v-model="form.promocao_fim"
                                type="date"
                                label="Fim da Promoção"
                                :error="form.errors.promocao_fim"
                            />
                        </div>
                    </div>

                    <!-- Estoque -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Controle de Estoque</h3>
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div class="flex items-center">
                                <input
                                    id="controla_estoque"
                                    v-model="form.controla_estoque"
                                    type="checkbox"
                                    class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                                />
                                <label for="controla_estoque" class="ml-2 block text-sm text-gray-900">
                                    Controlar estoque deste produto
                                </label>
                            </div>

                            <div v-if="form.controla_estoque" class="sm:col-span-2 grid grid-cols-1 gap-6 sm:grid-cols-3">
                                <Input
                                    v-model="form.estoque_atual"
                                    type="number"
                                    step="0.001"
                                    min="0"
                                    label="Estoque Atual"
                                    placeholder="0.000"
                                    :error="form.errors.estoque_atual"
                                />

                                <Input
                                    v-model="form.estoque_minimo"
                                    type="number"
                                    step="0.001"
                                    min="0"
                                    label="Estoque Mínimo"
                                    placeholder="0.000"
                                    :error="form.errors.estoque_minimo"
                                />

                                <Input
                                    v-model="form.estoque_maximo"
                                    type="number"
                                    step="0.001"
                                    min="0"
                                    label="Estoque Máximo"
                                    placeholder="0.000"
                                    :error="form.errors.estoque_maximo"
                                />
                            </div>
                        </div>
                    </div>

                    <!-- Campos Fiscais -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Informações Fiscais</h3>
                        <p class="text-sm text-gray-500 mb-4">
                            Campos necessários para emissão de notas fiscais (opcional, pode ser preenchido posteriormente)
                        </p>
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <Input
                                v-model="form.ncm"
                                label="NCM"
                                placeholder="00000000"
                                :error="form.errors.ncm"
                                maxlength="8"
                                @input="formatNcm"
                            />

                            <Input
                                v-model="form.cest"
                                label="CEST"
                                placeholder="0000000"
                                :error="form.errors.cest"
                                maxlength="7"
                                @input="formatCest"
                            />

                            <Input
                                v-model="form.cfop"
                                label="CFOP"
                                placeholder="0000"
                                :error="form.errors.cfop"
                                maxlength="4"
                                @input="formatCfop"
                            />

                            <Select
                                v-model="form.origem"
                                label="Origem"
                                placeholder="Selecione a origem"
                                :options="origemOptions"
                                option-value="value"
                                option-label="label"
                                :error="form.errors.origem"
                            />

                            <Input
                                v-model="form.cst_icms"
                                label="CST ICMS"
                                placeholder="000"
                                :error="form.errors.cst_icms"
                                maxlength="3"
                            />

                            <Input
                                v-model="form.aliquota_icms"
                                type="number"
                                step="0.01"
                                min="0"
                                max="100"
                                label="Alíquota ICMS (%)"
                                placeholder="0.00"
                                :error="form.errors.aliquota_icms"
                            />

                            <Input
                                v-model="form.cst_ipi"
                                label="CST IPI"
                                placeholder="00"
                                :error="form.errors.cst_ipi"
                                maxlength="2"
                            />

                            <Input
                                v-model="form.aliquota_ipi"
                                type="number"
                                step="0.01"
                                min="0"
                                max="100"
                                label="Alíquota IPI (%)"
                                placeholder="0.00"
                                :error="form.errors.aliquota_ipi"
                            />

                            <Input
                                v-model="form.cst_pis"
                                label="CST PIS"
                                placeholder="00"
                                :error="form.errors.cst_pis"
                                maxlength="2"
                            />

                            <Input
                                v-model="form.aliquota_pis"
                                type="number"
                                step="0.01"
                                min="0"
                                max="100"
                                label="Alíquota PIS (%)"
                                placeholder="0.00"
                                :error="form.errors.aliquota_pis"
                            />

                            <Input
                                v-model="form.cst_cofins"
                                label="CST COFINS"
                                placeholder="00"
                                :error="form.errors.cst_cofins"
                                maxlength="2"
                            />

                            <Input
                                v-model="form.aliquota_cofins"
                                type="number"
                                step="0.01"
                                min="0"
                                max="100"
                                label="Alíquota COFINS (%)"
                                placeholder="0.00"
                                :error="form.errors.aliquota_cofins"
                            />

                            <Select
                                v-model="form.tipo_produto"
                                label="Tipo"
                                placeholder="Selecione o tipo"
                                :options="tipoProdutoOptions"
                                option-value="value"
                                option-label="label"
                                :error="form.errors.tipo_produto"
                            />

                            <div class="flex items-center">
                                <input
                                    id="tributado"
                                    v-model="form.tributado"
                                    type="checkbox"
                                    class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                                />
                                <label for="tributado" class="ml-2 block text-sm text-gray-900">
                                    Produto tributado
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Dimensões e Peso -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Dimensões e Peso</h3>
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-4">
                            <Input
                                v-model="form.peso_gramas"
                                type="number"
                                min="0"
                                label="Peso (gramas)"
                                placeholder="0"
                                :error="form.errors.peso_gramas"
                            />

                            <Input
                                v-model="form.largura_cm"
                                type="number"
                                min="0"
                                label="Largura (cm)"
                                placeholder="0"
                                :error="form.errors.largura_cm"
                            />

                            <Input
                                v-model="form.altura_cm"
                                type="number"
                                min="0"
                                label="Altura (cm)"
                                placeholder="0"
                                :error="form.errors.altura_cm"
                            />

                            <Input
                                v-model="form.comprimento_cm"
                                type="number"
                                min="0"
                                label="Comprimento (cm)"
                                placeholder="0"
                                :error="form.errors.comprimento_cm"
                            />
                        </div>
                    </div>

                    <!-- Variações -->
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Variações do Produto</h3>
                            <Button
                                type="button"
                                variant="ghost"
                                size="sm"
                                @click="adicionarVariacao"
                            >
                                <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                Adicionar Variação
                            </Button>
                        </div>
                        <p class="text-sm text-gray-500 mb-4">
                            Adicione variações como tamanhos, cores, modelos, etc.
                        </p>
                        <div v-if="form.variacoes.length === 0" class="text-center py-8 border-2 border-dashed border-gray-300 rounded-lg">
                            <p class="text-sm text-gray-500">Nenhuma variação adicionada</p>
                        </div>
                        <div v-else class="space-y-4">
                            <div
                                v-for="(variacao, index) in form.variacoes"
                                :key="variacao.id || index"
                                class="p-4 border border-gray-200 rounded-lg bg-gray-50"
                            >
                                <div class="flex items-start justify-between mb-4">
                                    <h4 class="text-sm font-medium text-gray-900">Variação {{ index + 1 }}</h4>
                                    <Button
                                        type="button"
                                        variant="ghost"
                                        size="sm"
                                        @click="removerVariacao(index)"
                                    >
                                        <svg class="h-4 w-4 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </Button>
                                </div>
                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                                    <Input
                                        v-model="variacao.nome"
                                        label="Nome da Variação"
                                        placeholder="Ex: Tamanho P, Cor Vermelha"
                                        :error="form.errors[`variacoes.${index}.nome`]"
                                        required
                                    />
                                    <Input
                                        v-model="variacao.codigo"
                                        label="Código"
                                        placeholder="Código único"
                                        :error="form.errors[`variacoes.${index}.codigo`]"
                                    />
                                    <Input
                                        v-model="variacao.codigo_barras"
                                        label="Código de Barras"
                                        placeholder="0000000000000"
                                        :error="form.errors[`variacoes.${index}.codigo_barras`]"
                                    />
                                    <Input
                                        v-model="variacao.preco_adicional"
                                        type="number"
                                        step="0.01"
                                        label="Preço Adicional"
                                        placeholder="0.00"
                                        :error="form.errors[`variacoes.${index}.preco_adicional`]"
                                    />
                                    <Input
                                        v-model="variacao.estoque_atual"
                                        type="number"
                                        step="0.001"
                                        min="0"
                                        label="Estoque Atual"
                                        placeholder="0"
                                        :error="form.errors[`variacoes.${index}.estoque_atual`]"
                                    />
                                    <Input
                                        v-model="variacao.ordem"
                                        type="number"
                                        min="0"
                                        label="Ordem"
                                        placeholder="0"
                                        :error="form.errors[`variacoes.${index}.ordem`]"
                                    />
                                    <div class="flex items-center pt-6">
                                        <input
                                            :id="`variacao_ativo_${index}`"
                                            v-model="variacao.ativo"
                                            type="checkbox"
                                            class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                                        />
                                        <label :for="`variacao_ativo_${index}`" class="ml-2 block text-sm text-gray-900">
                                            Variação ativa
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Observações e Status -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Informações Adicionais</h3>
                        <div class="space-y-6">
                            <Textarea
                                v-model="form.observacoes"
                                label="Observações"
                                placeholder="Informações adicionais sobre o produto"
                                :rows="4"
                                :error="form.errors.observacoes"
                            />

                            <div class="flex items-center gap-6">
                                <div class="flex items-center">
                                    <input
                                        id="ativo"
                                        v-model="form.ativo"
                                        type="checkbox"
                                        class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                                    />
                                    <label for="ativo" class="ml-2 block text-sm text-gray-900">
                                        Produto ativo
                                    </label>
                                </div>

                                <div class="flex items-center">
                                    <input
                                        id="destaque"
                                        v-model="form.destaque"
                                        type="checkbox"
                                        class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                                    />
                                    <label for="destaque" class="ml-2 block text-sm text-gray-900">
                                        Produto em destaque
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Ações -->
                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                        <Button
                            type="button"
                            variant="ghost"
                            @click="goBack"
                            :disabled="form.processing"
                        >
                            Cancelar
                        </Button>
                        <Button
                            type="submit"
                            variant="primary"
                            :loading="form.processing"
                        >
                            Salvar Alterações
                        </Button>
                    </div>
                </form>
            </Card>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { computed } from 'vue';
import { useForm, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/Authenticated.vue';
import { Button, Input, Select, Textarea, Card } from '@/Shared/Components';
import { useToast } from '@/Shared/Composables/useToast';

const props = defineProps({
    produto: {
        type: Object,
        required: true,
    },
    categorias: {
        type: Array,
        default: () => [],
    },
    modules: {
        type: Array,
        default: () => [],
    },
});

const { success, error } = useToast();

const form = useForm({
    // Dados básicos
    nome: props.produto?.nome || '',
    descricao: props.produto?.descricao || '',
    categoria_id: props.produto?.categoria_id || null,
    codigo: props.produto?.codigo || '',
    codigo_barras: props.produto?.codigo_barras || '',
    unidade_medida: props.produto?.unidade_medida || 'UN',
    marca: props.produto?.marca || '',
    modelo: props.produto?.modelo || '',
    // Preços
    preco_custo: props.produto?.preco_custo || '',
    preco_venda: props.produto?.preco_venda || '',
    preco_promocional: props.produto?.preco_promocional || '',
    promocao_inicio: props.produto?.promocao_inicio || '',
    promocao_fim: props.produto?.promocao_fim || '',
    // Estoque
    estoque_atual: props.produto?.estoque_atual || '',
    estoque_minimo: props.produto?.estoque_minimo || '',
    estoque_maximo: props.produto?.estoque_maximo || '',
    controla_estoque: props.produto?.controla_estoque ?? true,
    // Campos fiscais
    ncm: props.produto?.ncm || '',
    cest: props.produto?.cest || '',
    cfop: props.produto?.cfop || '',
    origem: props.produto?.origem ?? 0,
    cst_icms: props.produto?.cst_icms || '',
    aliquota_icms: props.produto?.aliquota_icms || '',
    cst_ipi: props.produto?.cst_ipi || '',
    aliquota_ipi: props.produto?.aliquota_ipi || '',
    cst_pis: props.produto?.cst_pis || '',
    aliquota_pis: props.produto?.aliquota_pis || '',
    cst_cofins: props.produto?.cst_cofins || '',
    aliquota_cofins: props.produto?.aliquota_cofins || '',
    tipo_produto: props.produto?.tipo_produto || 'PRODUTO',
    tributado: props.produto?.tributado ?? true,
    // Dimensões
    peso_gramas: props.produto?.peso_gramas || '',
    largura_cm: props.produto?.largura_cm || '',
    altura_cm: props.produto?.altura_cm || '',
    comprimento_cm: props.produto?.comprimento_cm || '',
    // Status
    ativo: props.produto?.ativo ?? true,
    destaque: props.produto?.destaque ?? false,
    observacoes: props.produto?.observacoes || '',
    // Variações
    variacoes: props.produto?.variacoes?.map(v => ({
        id: v.id,
        nome: v.nome || '',
        codigo: v.codigo || '',
        codigo_barras: v.codigo_barras || '',
        preco_adicional: v.preco_adicional || 0,
        estoque_atual: v.estoque_atual || 0,
        ativo: v.ativo ?? true,
        ordem: v.ordem || 0,
    })) || [],
});

const categoriaOptions = computed(() => {
    return props.categorias.map(cat => ({
        id: cat.id,
        nome: cat.nome,
    }));
});

const unidadeMedidaOptions = [
    { value: 'UN', label: 'Unidade (UN)' },
    { value: 'KG', label: 'Quilograma (KG)' },
    { value: 'LT', label: 'Litro (LT)' },
    { value: 'MT', label: 'Metro (MT)' },
    { value: 'M2', label: 'Metro Quadrado (M²)' },
    { value: 'M3', label: 'Metro Cúbico (M³)' },
    { value: 'PC', label: 'Peça (PC)' },
    { value: 'CT', label: 'Cento (CT)' },
    { value: 'CX', label: 'Caixa (CX)' },
    { value: 'FD', label: 'Fardo (FD)' },
    { value: 'RL', label: 'Rolo (RL)' },
    { value: 'GL', label: 'Galão (GL)' },
];

const origemOptions = [
    { value: 0, label: '0 - Nacional' },
    { value: 1, label: '1 - Estrangeira - Importação direta' },
    { value: 2, label: '2 - Estrangeira - Adquirida no mercado interno' },
    { value: 3, label: '3 - Nacional - Mercadoria com mais de 40% de conteúdo estrangeiro' },
    { value: 4, label: '4 - Nacional - Produção em conformidade com processos básicos' },
    { value: 5, label: '5 - Nacional - Mercadoria com menos de 40% de conteúdo estrangeiro' },
    { value: 6, label: '6 - Estrangeira - Importação direta sem similar nacional' },
    { value: 7, label: '7 - Estrangeira - Adquirida no mercado interno sem similar nacional' },
    { value: 8, label: '8 - Nacional - Mercadoria com benefício de redução do IPI' },
];

const tipoProdutoOptions = [
    { value: 'PRODUTO', label: 'Produto' },
    { value: 'SERVICO', label: 'Serviço' },
];

const formatNcm = (event) => {
    let value = event.target.value.replace(/\D/g, '');
    if (value.length <= 8) {
        form.ncm = value;
    }
};

const formatCest = (event) => {
    let value = event.target.value.replace(/\D/g, '');
    if (value.length <= 7) {
        form.cest = value;
    }
};

const formatCfop = (event) => {
    let value = event.target.value.replace(/\D/g, '');
    if (value.length <= 4) {
        form.cfop = value;
    }
};

const adicionarVariacao = () => {
    form.variacoes.push({
        nome: '',
        codigo: '',
        codigo_barras: '',
        preco_adicional: 0,
        estoque_atual: 0,
        ativo: true,
        ordem: form.variacoes.length,
    });
};

const removerVariacao = (index) => {
    form.variacoes.splice(index, 1);
    // Reordenar
    form.variacoes.forEach((variacao, idx) => {
        variacao.ordem = idx;
    });
};

const submit = () => {
    form.put(`/produtos/${props.produto.id}`, {
        onSuccess: () => {
            success('Produto atualizado com sucesso!');
        },
        onError: () => {
            error('Erro ao atualizar produto. Verifique os dados e tente novamente.');
        },
    });
};

const viewProduto = () => {
    router.visit(`/produtos/${props.produto.id}`);
};

const goBack = () => {
    router.visit('/produtos');
};
</script>

