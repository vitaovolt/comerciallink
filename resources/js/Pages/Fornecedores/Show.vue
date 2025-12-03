<template>
    <AuthenticatedLayout :modules="modules">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-3">
                        <h1 class="text-2xl font-bold text-gray-900">{{ fornecedor.nome }}</h1>
                        <span
                            :class="[
                                'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                                fornecedor.ativo ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800',
                            ]"
                        >
                            {{ fornecedor.ativo ? 'Ativo' : 'Inativo' }}
                        </span>
                    </div>
                    <p class="mt-1 text-sm text-gray-500">
                        ID: {{ fornecedor.id }} | Cadastrado em {{ formatDate(fornecedor.created_at) }}
                    </p>
                </div>
                <div class="flex gap-3">
                    <Button variant="ghost" @click="editFornecedor">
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
                                <dt class="text-sm font-medium text-gray-500">Razão Social</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ fornecedor.nome || '-' }}</dd>
                            </div>
                            <div v-if="fornecedor.nome_fantasia">
                                <dt class="text-sm font-medium text-gray-500">Nome Fantasia</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ fornecedor.nome_fantasia }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">CNPJ</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ formatCnpj(fornecedor.cnpj) || '-' }}</dd>
                            </div>
                            <div v-if="fornecedor.inscricao_estadual">
                                <dt class="text-sm font-medium text-gray-500">Inscrição Estadual</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ fornecedor.inscricao_estadual }}</dd>
                            </div>
                        </dl>
                    </Card>

                    <!-- Contato -->
                    <Card title="Contato">
                        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Email</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    <a
                                        v-if="fornecedor.email"
                                        :href="`mailto:${fornecedor.email}`"
                                        class="text-indigo-600 hover:text-indigo-500"
                                    >
                                        {{ fornecedor.email }}
                                    </a>
                                    <span v-else>-</span>
                                </dd>
                            </div>
                            <div v-if="fornecedor.contato">
                                <dt class="text-sm font-medium text-gray-500">Nome do Contato</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ fornecedor.contato }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Telefone</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    <a
                                        v-if="fornecedor.telefone"
                                        :href="`tel:${fornecedor.telefone.replace(/\D/g, '')}`"
                                        class="text-indigo-600 hover:text-indigo-500"
                                    >
                                        {{ formatPhone(fornecedor.telefone) }}
                                    </a>
                                    <span v-else>-</span>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Celular</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    <a
                                        v-if="fornecedor.celular"
                                        :href="`tel:${fornecedor.celular.replace(/\D/g, '')}`"
                                        class="text-indigo-600 hover:text-indigo-500"
                                    >
                                        {{ formatPhone(fornecedor.celular) }}
                                    </a>
                                    <span v-else>-</span>
                                </dd>
                            </div>
                        </dl>
                    </Card>

                    <!-- Endereço -->
                    <Card title="Endereço">
                        <dl class="grid grid-cols-1 gap-4">
                            <div v-if="fornecedor.endereco">
                                <dt class="text-sm font-medium text-gray-500">Logradouro</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ fornecedor.endereco }}
                                    <span v-if="fornecedor.numero">, {{ fornecedor.numero }}</span>
                                    <span v-if="fornecedor.complemento"> - {{ fornecedor.complemento }}</span>
                                </dd>
                            </div>
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                                <div v-if="fornecedor.bairro">
                                    <dt class="text-sm font-medium text-gray-500">Bairro</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ fornecedor.bairro }}</dd>
                                </div>
                                <div v-if="fornecedor.cidade">
                                    <dt class="text-sm font-medium text-gray-500">Cidade</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ fornecedor.cidade }}</dd>
                                </div>
                                <div v-if="fornecedor.estado">
                                    <dt class="text-sm font-medium text-gray-500">Estado</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ fornecedor.estado }}</dd>
                                </div>
                            </div>
                            <div v-if="fornecedor.cep">
                                <dt class="text-sm font-medium text-gray-500">CEP</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ formatCep(fornecedor.cep) }}</dd>
                            </div>
                            <div v-if="!fornecedor.endereco && !fornecedor.bairro && !fornecedor.cidade">
                                <p class="text-sm text-gray-500">Nenhum endereço cadastrado</p>
                            </div>
                        </dl>
                    </Card>

                    <!-- Dados Bancários -->
                    <Card v-if="fornecedor.banco || fornecedor.agencia || fornecedor.conta || fornecedor.pix" title="Dados Bancários">
                        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div v-if="fornecedor.banco">
                                <dt class="text-sm font-medium text-gray-500">Banco</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ fornecedor.banco }}</dd>
                            </div>
                            <div v-if="fornecedor.agencia">
                                <dt class="text-sm font-medium text-gray-500">Agência</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ fornecedor.agencia }}</dd>
                            </div>
                            <div v-if="fornecedor.conta">
                                <dt class="text-sm font-medium text-gray-500">Conta</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ fornecedor.conta }}
                                    <span v-if="fornecedor.tipo_conta">
                                        ({{ fornecedor.tipo_conta === 'corrente' ? 'Conta Corrente' : 'Conta Poupança' }})
                                    </span>
                                </dd>
                            </div>
                            <div v-if="fornecedor.pix">
                                <dt class="text-sm font-medium text-gray-500">Chave PIX</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ fornecedor.pix }}</dd>
                            </div>
                        </dl>
                    </Card>

                    <!-- Observações -->
                    <Card v-if="fornecedor.observacoes" title="Observações">
                        <p class="text-sm text-gray-900 whitespace-pre-wrap">{{ fornecedor.observacoes }}</p>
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
                                            fornecedor.ativo ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800',
                                        ]"
                                    >
                                        {{ fornecedor.ativo ? 'Ativo' : 'Inativo' }}
                                    </span>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Cadastrado em</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ formatDate(fornecedor.created_at) }}</dd>
                            </div>
                            <div v-if="fornecedor.updated_at !== fornecedor.created_at">
                                <dt class="text-sm font-medium text-gray-500">Última atualização</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ formatDate(fornecedor.updated_at) }}</dd>
                            </div>
                        </dl>
                    </Card>

                    <!-- Ações -->
                    <Card title="Ações">
                        <div class="space-y-2">
                            <Button
                                variant="primary"
                                class="w-full"
                                @click="editFornecedor"
                            >
                                Editar Fornecedor
                            </Button>
                            <Button
                                variant="danger"
                                class="w-full"
                                @click="confirmDelete"
                            >
                                Excluir Fornecedor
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
                        Tem certeza que deseja excluir o fornecedor
                        <span class="font-semibold text-gray-900">
                            "{{ fornecedor.nome }}"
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
    fornecedor: {
        type: Object,
        required: true,
    },
    modules: {
        type: Array,
        default: () => [],
    },
});

const { success, error } = useToast();

const formatCnpj = (cnpj) => {
    if (!cnpj) return '-';
    return cnpj.replace(/(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})/, '$1.$2.$3/$4-$5');
};

const formatPhone = (phone) => {
    if (!phone) return '-';
    const numbers = phone.replace(/\D/g, '');
    if (numbers.length === 11) {
        return numbers.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
    } else if (numbers.length === 10) {
        return numbers.replace(/(\d{2})(\d{4})(\d{4})/, '($1) $2-$3');
    }
    return phone;
};

const formatCep = (cep) => {
    if (!cep) return '-';
    const numbers = cep.replace(/\D/g, '');
    if (numbers.length === 8) {
        return numbers.replace(/(\d{5})(\d{3})/, '$1-$2');
    }
    return cep;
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

const editFornecedor = () => {
    router.visit(`/fornecedores/${props.fornecedor.id}/edit`);
};

const showDeleteModal = ref(false);

const confirmDelete = () => {
    showDeleteModal.value = true;
};

const executeDelete = () => {
    router.delete(`/fornecedores/${props.fornecedor.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            success('Fornecedor excluído com sucesso!');
            router.visit('/fornecedores');
        },
        onError: () => {
            error('Erro ao excluir fornecedor. Tente novamente.');
            showDeleteModal.value = false;
        },
    });
};

const cancelDelete = () => {
    showDeleteModal.value = false;
};

const goBack = () => {
    router.visit('/fornecedores');
};
</script>



