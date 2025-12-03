<template>
    <AuthenticatedLayout :modules="modules">
        <div class="h-[calc(100vh-8rem)] flex flex-col gap-4">
            <!-- Header do PDV -->
            <div class="flex items-center justify-between bg-white p-4 rounded-lg shadow">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">PDV - Ponto de Venda</h1>
                    <p class="text-sm text-gray-500">Sistema de vendas</p>
                </div>
                <div class="flex items-center gap-4">
                    <Button @click="abrirHistorico" variant="outline">
                        <svg class="mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Vendas do Dia
                    </Button>
                </div>
            </div>

            <!-- Seleção de Tipo de Venda -->
            <Card class="overflow-hidden">
                <div class="p-4">
                    <label class="block text-sm font-medium text-gray-700 mb-3">Tipo de Venda</label>
                    <div class="grid grid-cols-2 gap-4">
                        <button
                            @click="tipoVenda = 'balcao'"
                            :class="[
                                'p-4 border-2 rounded-lg transition-all text-left',
                                tipoVenda === 'balcao'
                                    ? 'border-blue-500 bg-blue-50'
                                    : 'border-gray-200 hover:border-gray-300'
                            ]"
                        >
                            <div class="flex items-center gap-3">
                                <div :class="[
                                    'w-5 h-5 rounded-full border-2 flex items-center justify-center',
                                    tipoVenda === 'balcao' ? 'border-blue-500 bg-blue-500' : 'border-gray-300'
                                ]">
                                    <div v-if="tipoVenda === 'balcao'" class="w-2 h-2 rounded-full bg-white"></div>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900">Venda no Estabelecimento</div>
                                    <div class="text-sm text-gray-500">Cliente retira no local</div>
                                </div>
                            </div>
                        </button>
                        <button
                            @click="tipoVenda = 'delivery'"
                            :class="[
                                'p-4 border-2 rounded-lg transition-all text-left',
                                tipoVenda === 'delivery'
                                    ? 'border-green-500 bg-green-50'
                                    : 'border-gray-200 hover:border-gray-300'
                            ]"
                        >
                            <div class="flex items-center gap-3">
                                <div :class="[
                                    'w-5 h-5 rounded-full border-2 flex items-center justify-center',
                                    tipoVenda === 'delivery' ? 'border-green-500 bg-green-500' : 'border-gray-300'
                                ]">
                                    <div v-if="tipoVenda === 'delivery'" class="w-2 h-2 rounded-full bg-white"></div>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900">Delivery</div>
                                    <div class="text-sm text-gray-500">Entrega no endereço do cliente</div>
                                </div>
                            </div>
                        </button>
                    </div>
                </div>
            </Card>

            <!-- Área Principal - Grid com 2 colunas -->
            <div class="flex-1 grid grid-cols-1 lg:grid-cols-3 gap-4 overflow-hidden">
                <!-- Coluna Esquerda: Busca e Produtos (2/3) -->
                <div class="lg:col-span-2 flex flex-col gap-4 overflow-hidden">
                    <!-- Busca de Produtos -->
                    <Card class="overflow-hidden">
                        <div class="p-4">
                            <div class="flex gap-2">
                                <div class="flex-1">
                                    <Input
                                        v-model="buscaProduto"
                                        placeholder="Digite código, código de barras ou nome do produto..."
                                        @keyup.enter="buscarProduto"
                                        @input="buscarProduto"
                                        autofocus
                                        class="text-lg"
                                    >
                                        <template #prefix>
                                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                            </svg>
                                        </template>
                                    </Input>
                                </div>
                                <Button @click="limparBusca" variant="ghost" size="lg">
                                    Limpar
                                </Button>
                            </div>
                        </div>
                    </Card>

                    <!-- Seleção de Cliente -->
                    <Card class="overflow-hidden">
                        <div class="p-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Cliente
                                <span v-if="tipoVenda === 'delivery'" class="text-red-500">*</span>
                                <span v-else class="text-gray-400 text-xs">(Opcional)</span>
                            </label>
                            <div class="flex gap-2">
                                <div class="flex-1">
                                    <Input
                                        v-model="buscaCliente"
                                        placeholder="Buscar cliente por nome, CPF ou telefone..."
                                        @input="buscarCliente"
                                    >
                                        <template #prefix>
                                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                        </template>
                                    </Input>
                                </div>
                                <Button v-if="clienteSelecionado" @click="removerCliente" variant="danger" size="lg">
                                    Remover
                                </Button>
                            </div>
                            <!-- Lista de clientes encontrados -->
                            <div v-if="clientesEncontrados.length > 0 && !clienteSelecionado" class="mt-2 max-h-40 overflow-y-auto border border-gray-200 rounded-md">
                                <button
                                    v-for="cliente in clientesEncontrados"
                                    :key="cliente.id"
                                    @click="selecionarCliente(cliente)"
                                    class="w-full text-left px-4 py-2 hover:bg-gray-50 border-b border-gray-100 last:border-b-0"
                                >
                                    <div class="font-medium">{{ cliente.nome }}</div>
                                    <div class="text-sm text-gray-500">
                                        <span v-if="cliente.cpf">{{ formatCPF(cliente.cpf) }}</span>
                                        <span v-if="cliente.telefone"> • {{ formatPhone(cliente.telefone) }}</span>
                                    </div>
                                </button>
                            </div>
                            <!-- Cliente selecionado -->
                            <div v-if="clienteSelecionado" class="mt-2 p-3 bg-green-50 border border-green-200 rounded-md">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <div class="font-medium text-green-900">{{ clienteSelecionado.nome }}</div>
                                        <div class="text-sm text-green-700">
                                            <span v-if="clienteSelecionado.cpf">{{ formatCPF(clienteSelecionado.cpf) }}</span>
                                            <span v-if="clienteSelecionado.telefone"> • {{ formatPhone(clienteSelecionado.telefone) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Aviso para delivery sem cliente -->
                            <div v-if="tipoVenda === 'delivery' && !clienteSelecionado" class="mt-2 p-2 bg-yellow-50 border border-yellow-200 rounded-md">
                                <p class="text-sm text-yellow-800">
                                    <svg class="inline h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    Para vendas delivery, é necessário selecionar um cliente
                                </p>
                            </div>
                        </div>
                    </Card>

                    <!-- Endereço de Entrega (apenas para delivery) -->
                    <Card v-if="tipoVenda === 'delivery'" class="overflow-hidden">
                        <div class="p-4">
                            <h3 class="text-sm font-medium text-gray-900 mb-3">Endereço de Entrega</h3>
                            
                            <!-- Se cliente selecionado, mostrar endereço -->
                            <div v-if="clienteSelecionado && temEndereco" class="space-y-3">
                                <div class="p-3 bg-gray-50 border border-gray-200 rounded-md">
                                    <div class="text-sm text-gray-600">
                                        <div class="font-medium text-gray-900 mb-1">Usando endereço cadastrado:</div>
                                        <div>{{ enderecoCompleto }}</div>
                                    </div>
                                </div>
                                <Button @click="editarEndereco = true" variant="outline" size="sm">
                                    Alterar Endereço
                                </Button>
                            </div>

                            <!-- Formulário de endereço (se não tiver ou quiser editar) -->
                            <div v-if="!temEndereco || editarEndereco" class="space-y-3">
                                <div v-if="clienteSelecionado && !temEndereco" class="p-2 bg-yellow-50 border border-yellow-200 rounded-md mb-3">
                                    <p class="text-sm text-yellow-800">
                                        <svg class="inline h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                        Cliente não possui endereço cadastrado. Informe o endereço de entrega abaixo.
                                    </p>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    <div class="md:col-span-2">
                                        <Input
                                            v-model="enderecoEntrega.endereco"
                                            label="Logradouro"
                                            placeholder="Rua, Avenida, etc."
                                            :required="tipoVenda === 'delivery'"
                                        />
                                    </div>
                                    <Input
                                        v-model="enderecoEntrega.numero"
                                        label="Número"
                                        placeholder="123"
                                        :required="tipoVenda === 'delivery'"
                                    />
                                    <Input
                                        v-model="enderecoEntrega.complemento"
                                        label="Complemento"
                                        placeholder="Apto, Bloco, etc."
                                    />
                                    <Input
                                        v-model="enderecoEntrega.bairro"
                                        label="Bairro"
                                        placeholder="Nome do bairro"
                                        :required="tipoVenda === 'delivery'"
                                    />
                                    <Input
                                        v-model="enderecoEntrega.cidade"
                                        label="Cidade"
                                        placeholder="Nome da cidade"
                                        :required="tipoVenda === 'delivery'"
                                    />
                                    <Input
                                        v-model="enderecoEntrega.estado"
                                        label="Estado"
                                        placeholder="UF"
                                        maxlength="2"
                                        :required="tipoVenda === 'delivery'"
                                    />
                                    <Input
                                        v-model="enderecoEntrega.cep"
                                        label="CEP"
                                        placeholder="00000-000"
                                        :required="tipoVenda === 'delivery'"
                                    />
                                    <Input
                                        v-model="enderecoEntrega.telefone"
                                        label="Telefone de Contato"
                                        placeholder="(00) 00000-0000"
                                    />
                                </div>
                            </div>
                        </div>
                    </Card>

                    <!-- Lista de Produtos -->
                    <Card class="flex-1 overflow-hidden flex flex-col">
                        <div class="p-4 border-b border-gray-200">
                            <h3 class="font-medium text-gray-900">Produtos</h3>
                        </div>
                        <div class="flex-1 overflow-y-auto p-4">
                            <div v-if="produtosCarregados.length === 0" class="text-center text-gray-500 py-8">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                                <p class="mt-2">Digite acima para buscar produtos</p>
                            </div>
                            <div v-else class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                <button
                                    v-for="produto in produtosCarregados"
                                    :key="produto.id"
                                    @click="adicionarAoCarrinho(produto)"
                                    :disabled="!produto.tem_estoque && produto.controla_estoque"
                                    :class="[
                                        'p-3 border rounded-lg text-left transition-all',
                                        produto.tem_estoque || !produto.controla_estoque
                                            ? 'border-gray-200 hover:border-blue-500 hover:bg-blue-50 cursor-pointer'
                                            : 'border-red-200 bg-red-50 opacity-60 cursor-not-allowed'
                                    ]"
                                >
                                    <div class="font-medium text-sm truncate">{{ produto.nome }}</div>
                                    <div class="text-xs text-gray-500 mt-1">
                                        <span v-if="produto.codigo">Cód: {{ produto.codigo }}</span>
                                    </div>
                                    <div class="mt-2 font-bold text-blue-600">
                                        {{ formatCurrency(produto.preco_atual) }}
                                        <span v-if="produto.em_promocao" class="text-xs text-green-600"> (Promoção)</span>
                                    </div>
                                    <div v-if="produto.controla_estoque" class="text-xs mt-1" :class="produto.tem_estoque ? 'text-gray-500' : 'text-red-600'">
                                        Estoque: {{ produto.estoque_atual }}
                                    </div>
                                </button>
                            </div>
                        </div>
                    </Card>
                </div>

                <!-- Coluna Direita: Carrinho e Finalização (1/3) -->
                <div class="lg:col-span-1 flex flex-col gap-4 overflow-hidden">
                    <!-- Carrinho -->
                    <Card class="flex-1 overflow-hidden flex flex-col">
                        <div class="p-4 border-b border-gray-200">
                            <h3 class="font-medium text-gray-900">Carrinho</h3>
                        </div>
                        <div class="flex-1 overflow-y-auto p-4">
                            <div v-if="carrinho.length === 0" class="text-center text-gray-500 py-8">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                <p class="mt-2">Carrinho vazio</p>
                            </div>
                            <div v-else class="space-y-2">
                                <div
                                    v-for="(item, index) in carrinho"
                                    :key="index"
                                    class="p-3 border border-gray-200 rounded-lg"
                                >
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <div class="font-medium text-sm">{{ item.nome }}</div>
                                            <div class="text-xs text-gray-500">
                                                {{ formatCurrency(item.preco_unitario) }} x {{ item.quantidade }}
                                            </div>
                                        </div>
                                        <div class="text-right ml-2">
                                            <div class="font-medium">{{ formatCurrency(item.subtotal) }}</div>
                                            <button
                                                @click="removerDoCarrinho(index)"
                                                class="text-red-600 hover:text-red-800 text-xs mt-1"
                                            >
                                                Remover
                                            </button>
                                        </div>
                                    </div>
                                    <div class="mt-2 flex items-center gap-2">
                                        <button
                                            @click="alterarQuantidade(index, -1)"
                                            class="w-8 h-8 flex items-center justify-center border border-gray-300 rounded hover:bg-gray-50"
                                        >
                                            -
                                        </button>
                                        <input
                                            v-model.number="item.quantidade"
                                            @change="atualizarSubtotal(index)"
                                            type="number"
                                            min="0.001"
                                            step="0.001"
                                            class="w-20 px-2 py-1 text-sm border border-gray-300 rounded text-center"
                                        />
                                        <button
                                            @click="alterarQuantidade(index, 1)"
                                            class="w-8 h-8 flex items-center justify-center border border-gray-300 rounded hover:bg-gray-50"
                                        >
                                            +
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </Card>

                    <!-- Totais e Finalização -->
                    <Card class="overflow-hidden">
                        <div class="p-4 space-y-4">
                            <!-- Totais -->
                            <div class="space-y-2 border-b border-gray-200 pb-4">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Subtotal:</span>
                                    <span class="font-medium">{{ formatCurrency(subtotal) }}</span>
                                </div>
                                <!-- Taxa de Entrega (apenas para delivery) -->
                                <div v-if="tipoVenda === 'delivery'" class="flex justify-between text-sm items-center">
                                    <div class="flex items-center gap-2 flex-1">
                                        <span class="text-gray-600">Taxa de Entrega:</span>
                                        <input
                                            v-model.number="taxaEntrega"
                                            type="number"
                                            step="0.01"
                                            min="0"
                                            placeholder="0.00"
                                            class="w-24 px-2 py-1 text-sm border border-gray-300 rounded focus:ring-blue-500 focus:border-blue-500"
                                            @input="calcularTotal"
                                        />
                                    </div>
                                    <span class="font-medium">{{ formatCurrency(taxaEntrega || 0) }}</span>
                                </div>
                                <div class="flex justify-between pt-2 border-t border-gray-200">
                                    <span class="text-gray-900 font-medium">Total:</span>
                                    <span class="text-xl font-bold text-blue-600">{{ formatCurrency(total) }}</span>
                                </div>
                            </div>

                            <!-- Formas de Pagamento -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Forma de Pagamento</label>
                                <Select
                                    v-model="formaPagamento"
                                    :options="formasPagamento"
                                    option-value="value"
                                    option-label="label"
                                    placeholder="Selecione..."
                                />
                            </div>

                            <!-- Valor Recebido (para dinheiro) -->
                            <div v-if="formaPagamento === 'dinheiro'">
                                <Input
                                    v-model.number="valorRecebido"
                                    type="number"
                                    step="0.01"
                                    label="Valor Recebido"
                                    placeholder="0.00"
                                    @input="calcularTroco"
                                />
                                <div v-if="troco > 0" class="mt-2 p-2 bg-green-50 border border-green-200 rounded">
                                    <div class="text-sm text-green-800 font-medium">
                                        Troco: {{ formatCurrency(troco) }}
                                    </div>
                                </div>
                                <div v-else-if="troco < 0" class="mt-2 p-2 bg-red-50 border border-red-200 rounded">
                                    <div class="text-sm text-red-800 font-medium">
                                        Faltam: {{ formatCurrency(Math.abs(troco)) }}
                                    </div>
                                </div>
                            </div>

                            <!-- Botões de Ação -->
                            <div class="space-y-2">
                                <Button
                                    @click="limparCarrinho"
                                    variant="outline"
                                    class="w-full"
                                    :disabled="carrinho.length === 0"
                                >
                                    Limpar Carrinho
                                </Button>
                                <Button
                                    @click="finalizarVenda"
                                    variant="primary"
                                    class="w-full"
                                    :disabled="!podeFinalizar"
                                    :loading="processando"
                                >
                                    <svg class="mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Finalizar Venda
                                </Button>
                            </div>
                        </div>
                    </Card>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/Authenticated.vue';
import Card from '@/Shared/Components/Card.vue';
import Button from '@/Shared/Components/Button.vue';
import Input from '@/Shared/Components/Input.vue';
import Select from '@/Shared/Components/Select.vue';
import { useToast } from '@/Shared/Composables/useToast';

const page = usePage();
const { success, error } = useToast();

const modules = computed(() => page.props.modules || []);

// Dados
const tipoVenda = ref('balcao'); // 'balcao' ou 'delivery'
const buscaProduto = ref('');
const buscaCliente = ref('');
const produtosCarregados = ref([]);
const clientesEncontrados = ref([]);
const clienteSelecionado = ref(null);
const carrinho = ref([]);
const formaPagamento = ref('');
const valorRecebido = ref(0);
const troco = ref(0);
const taxaEntrega = ref(0);
const processando = ref(false);
const editarEndereco = ref(false);

// Endereço de entrega
const enderecoEntrega = ref({
    endereco: '',
    numero: '',
    complemento: '',
    bairro: '',
    cidade: '',
    estado: '',
    cep: '',
    telefone: '',
});

// Formas de pagamento
const formasPagamento = [
    { value: 'dinheiro', label: 'Dinheiro' },
    { value: 'cartao_debito', label: 'Cartão de Débito' },
    { value: 'cartao_credito', label: 'Cartão de Crédito' },
    { value: 'pix', label: 'PIX' },
    { value: 'debito_conta', label: 'Débito em Conta' },
];

// Computed
const subtotal = computed(() => {
    return carrinho.value.reduce((sum, item) => sum + item.subtotal, 0);
});

const total = computed(() => {
    let totalCalculado = subtotal.value;
    if (tipoVenda.value === 'delivery') {
        totalCalculado += parseFloat(taxaEntrega.value) || 0;
    }
    return totalCalculado;
});

const podeFinalizar = computed(() => {
    const temItens = carrinho.value.length > 0;
    const temFormaPagamento = !!formaPagamento.value;
    const pagamentoValido = formaPagamento.value !== 'dinheiro' || valorRecebido.value >= total.value;
    
    // Para delivery, cliente e endereço são obrigatórios
    if (tipoVenda.value === 'delivery') {
        const temCliente = !!clienteSelecionado.value;
        const temEndereco = temEnderecoCompleto.value;
        return temItens && temFormaPagamento && pagamentoValido && temCliente && temEndereco;
    }
    
    return temItens && temFormaPagamento && pagamentoValido;
});

// Métodos
const buscarProduto = async () => {
    if (!buscaProduto.value.trim()) {
        produtosCarregados.value = [];
        return;
    }

    try {
        const response = await window.axios.post('/pdv/buscar-produto', {
            termo: buscaProduto.value,
        });
        produtosCarregados.value = response.data.produtos || [];
    } catch (err) {
        error('Erro ao buscar produtos');
        produtosCarregados.value = [];
    }
};

const limparBusca = () => {
    buscaProduto.value = '';
    produtosCarregados.value = [];
};

const buscarCliente = async () => {
    if (!buscaCliente.value.trim()) {
        clientesEncontrados.value = [];
        return;
    }

    try {
        const response = await window.axios.post('/pdv/buscar-cliente', {
            termo: buscaCliente.value,
        });
        clientesEncontrados.value = response.data.clientes || [];
    } catch (err) {
        clientesEncontrados.value = [];
    }
};

const selecionarCliente = (cliente) => {
    clienteSelecionado.value = cliente;
    clientesEncontrados.value = [];
    buscaCliente.value = '';
    
    // Se for delivery e cliente tem endereço, preencher automaticamente
    if (tipoVenda.value === 'delivery' && cliente) {
        preencherEnderecoDoCliente(cliente);
    }
};

const preencherEnderecoDoCliente = (cliente) => {
    if (cliente.endereco) {
        enderecoEntrega.value = {
            endereco: cliente.endereco || '',
            numero: cliente.numero || '',
            complemento: cliente.complemento || '',
            bairro: cliente.bairro || '',
            cidade: cliente.cidade || '',
            estado: cliente.estado || '',
            cep: cliente.cep || '',
            telefone: cliente.telefone || '',
        };
        editarEndereco.value = false;
    }
};

const temEndereco = computed(() => {
    return !!(clienteSelecionado.value?.endereco && clienteSelecionado.value?.bairro && clienteSelecionado.value?.cidade);
});

const temEnderecoCompleto = computed(() => {
    if (tipoVenda.value !== 'delivery') return true;
    
    // Se tem endereço do cliente cadastrado e não está editando
    if (temEndereco.value && !editarEndereco.value && clienteSelecionado.value) return true;
    
    // Verificar se campos obrigatórios estão preenchidos no formulário
    const end = enderecoEntrega.value;
    return !!(
        end.endereco && end.endereco.trim() &&
        end.numero && end.numero.trim() &&
        end.bairro && end.bairro.trim() &&
        end.cidade && end.cidade.trim() &&
        end.estado && end.estado.trim()
    );
});

const enderecoCompleto = computed(() => {
    if (!clienteSelecionado.value) return '';
    
    const cliente = clienteSelecionado.value;
    const partes = [];
    
    if (cliente.endereco) partes.push(cliente.endereco);
    if (cliente.numero) partes.push(cliente.numero);
    if (cliente.complemento) partes.push(cliente.complemento);
    if (cliente.bairro) partes.push(cliente.bairro);
    if (cliente.cidade) partes.push(cliente.cidade);
    if (cliente.estado) partes.push(cliente.estado);
    if (cliente.cep) partes.push(`CEP: ${cliente.cep}`);
    
    return partes.join(', ');
});

const calcularTotal = () => {
    // Atualiza o total quando a taxa de entrega muda
};

const removerCliente = () => {
    clienteSelecionado.value = null;
    buscaCliente.value = '';
};

const adicionarAoCarrinho = (produto) => {
    if (produto.controla_estoque && !produto.tem_estoque) {
        error('Produto sem estoque disponível');
        return;
    }

    // Verificar se já está no carrinho
    const index = carrinho.value.findIndex(item => item.produto_id === produto.id);
    
    if (index >= 0) {
        // Incrementar quantidade
        carrinho.value[index].quantidade += 1;
        atualizarSubtotal(index);
    } else {
        // Adicionar novo item
        carrinho.value.push({
            produto_id: produto.id,
            nome: produto.nome,
            preco_unitario: produto.preco_atual,
            quantidade: 1,
            subtotal: produto.preco_atual,
        });
    }
};

const removerDoCarrinho = (index) => {
    carrinho.value.splice(index, 1);
};

const alterarQuantidade = (index, delta) => {
    const item = carrinho.value[index];
    const novaQuantidade = item.quantidade + delta;
    
    if (novaQuantidade <= 0) {
        removerDoCarrinho(index);
        return;
    }
    
    item.quantidade = novaQuantidade;
    atualizarSubtotal(index);
};

const atualizarSubtotal = (index) => {
    const item = carrinho.value[index];
    item.subtotal = item.preco_unitario * item.quantidade;
};

const limparCarrinho = () => {
    if (confirm('Deseja limpar o carrinho?')) {
        carrinho.value = [];
        formaPagamento.value = '';
        valorRecebido.value = 0;
        troco.value = 0;
    }
};

const calcularTroco = async () => {
    if (formaPagamento.value !== 'dinheiro' || !valorRecebido.value) {
        troco.value = 0;
        return;
    }

    try {
        const response = await window.axios.post('/pdv/calcular-troco', {
            total: total.value,
            valor_recebido: valorRecebido.value,
        });
        
        troco.value = response.data.troco || 0;
    } catch (err) {
        troco.value = 0;
    }
};

const finalizarVenda = async () => {
    if (!podeFinalizar.value) {
        // Validar especificamente para delivery
        if (tipoVenda.value === 'delivery') {
            if (!clienteSelecionado.value) {
                error('Para vendas delivery, é necessário selecionar um cliente');
                return;
            }
            if (!temEnderecoCompleto.value) {
                error('Para vendas delivery, é necessário informar o endereço completo de entrega');
                return;
            }
        }
        return;
    }

    processando.value = true;

    try {
        // Preparar observações com endereço de entrega se for delivery
        let observacoes = '';
        if (tipoVenda.value === 'delivery') {
            const endereco = temEndereco.value && !editarEndereco.value
                ? enderecoCompleto.value
                : `${enderecoEntrega.value.endereco}, ${enderecoEntrega.value.numero}${enderecoEntrega.value.complemento ? ' - ' + enderecoEntrega.value.complemento : ''}, ${enderecoEntrega.value.bairro}, ${enderecoEntrega.value.cidade}/${enderecoEntrega.value.estado}${enderecoEntrega.value.cep ? ' - CEP: ' + enderecoEntrega.value.cep : ''}`;
            
            observacoes = `ENTREGA: ${endereco}`;
            if (enderecoEntrega.value.telefone) {
                observacoes += ` | Telefone: ${enderecoEntrega.value.telefone}`;
            }
        }

        const dadosVenda = {
            cliente_id: clienteSelecionado.value?.id || null,
            tipo: tipoVenda.value,
            itens: carrinho.value.map(item => ({
                produto_id: item.produto_id,
                quantidade: item.quantidade,
                preco_unitario: item.preco_unitario,
                desconto: 0,
            })),
            desconto: 0,
            taxa_entrega: tipoVenda.value === 'delivery' ? (parseFloat(taxaEntrega.value) || 0) : 0,
            observacoes: observacoes || null,
            pagamentos: [{
                forma_pagamento: formaPagamento.value,
                valor: total.value,
                valor_recebido: formaPagamento.value === 'dinheiro' ? valorRecebido.value : total.value,
            }],
        };

        const response = await window.axios.post('/pdv/criar-venda', dadosVenda);

        if (response.data.success) {
            success('Venda realizada com sucesso!');
            
            // Limpar tudo
            carrinho.value = [];
            clienteSelecionado.value = null;
            buscaProduto.value = '';
            buscaCliente.value = '';
            formaPagamento.value = '';
            valorRecebido.value = 0;
            troco.value = 0;
            taxaEntrega.value = 0;
            produtosCarregados.value = [];
            enderecoEntrega.value = {
                endereco: '',
                numero: '',
                complemento: '',
                bairro: '',
                cidade: '',
                estado: '',
                cep: '',
                telefone: '',
            };
            editarEndereco.value = false;
            
            // Opcional: redirecionar para detalhes da venda
            // router.visit(`/vendas/${response.data.venda.id}`);
        }
    } catch (err) {
        error(err.response?.data?.mensagem || 'Erro ao finalizar venda');
    } finally {
        processando.value = false;
    }
};

const abrirHistorico = () => {
    router.visit('/vendas');
};

// Formatação
const formatCurrency = (value) => {
    return new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL',
    }).format(value || 0);
};

const formatCPF = (cpf) => {
    if (!cpf) return '';
    return cpf.replace(/(\d{3})(\d{3})(\d{3})(\d{2})/, '$1.$2.$3-$4');
};

const formatPhone = (phone) => {
    if (!phone) return '';
    return phone.replace(/(\d{2})(\d{4,5})(\d{4})/, '($1) $2-$3');
};

// Watchers
watch(formaPagamento, () => {
    if (formaPagamento.value !== 'dinheiro') {
        valorRecebido.value = 0;
        troco.value = 0;
    }
});

watch(valorRecebido, calcularTroco);
watch(total, calcularTroco);
watch(tipoVenda, (novoTipo, tipoAnterior) => {
    // Limpar taxa de entrega quando mudar de delivery para balcão
    if (tipoAnterior === 'delivery' && novoTipo === 'balcao') {
        taxaEntrega.value = 0;
    }
    
    // Se tinha cliente selecionado e mudou para delivery, recarregar endereço
    if (novoTipo === 'delivery' && clienteSelecionado.value) {
        preencherEnderecoDoCliente(clienteSelecionado.value);
    }
});
</script>

