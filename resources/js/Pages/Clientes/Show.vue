<template>
    <AuthenticatedLayout :modules="modules">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-3">
                        <h1 class="text-2xl font-bold text-gray-900">{{ cliente.nome }}</h1>
                        <span
                            :class="[
                                'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                                cliente.ativo ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800',
                            ]"
                        >
                            {{ cliente.ativo ? 'Ativo' : 'Inativo' }}
                        </span>
                    </div>
                    <p class="mt-1 text-sm text-gray-500">
                        ID: {{ cliente.id }} | Cadastrado em {{ formatDate(cliente.created_at) }}
                    </p>
                </div>
                <div class="flex gap-3">
                    <Button variant="ghost" @click="editCliente">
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
                    <!-- Dados Pessoais -->
                    <Card title="Dados Pessoais">
                        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Nome Completo</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ cliente.nome || '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">CPF</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ formatCpf(cliente.cpf) || '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Email</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    <a
                                        v-if="cliente.email"
                                        :href="`mailto:${cliente.email}`"
                                        class="text-indigo-600 hover:text-indigo-500"
                                    >
                                        {{ cliente.email }}
                                    </a>
                                    <span v-else>-</span>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Telefone</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    <a
                                        v-if="cliente.telefone"
                                        :href="`tel:${cliente.telefone.replace(/\D/g, '')}`"
                                        class="text-indigo-600 hover:text-indigo-500"
                                    >
                                        {{ formatPhone(cliente.telefone) }}
                                    </a>
                                    <span v-else>-</span>
                                </dd>
                            </div>
                        </dl>
                    </Card>

                    <!-- Endereço -->
                    <Card title="Endereço">
                        <dl class="grid grid-cols-1 gap-4">
                            <div v-if="cliente.endereco">
                                <dt class="text-sm font-medium text-gray-500">Logradouro</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ cliente.endereco }}
                                    <span v-if="cliente.numero">, {{ cliente.numero }}</span>
                                    <span v-if="cliente.complemento"> - {{ cliente.complemento }}</span>
                                </dd>
                            </div>
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                                <div v-if="cliente.bairro">
                                    <dt class="text-sm font-medium text-gray-500">Bairro</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ cliente.bairro }}</dd>
                                </div>
                                <div v-if="cliente.cidade">
                                    <dt class="text-sm font-medium text-gray-500">Cidade</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ cliente.cidade }}</dd>
                                </div>
                                <div v-if="cliente.estado">
                                    <dt class="text-sm font-medium text-gray-500">Estado</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ cliente.estado }}</dd>
                                </div>
                            </div>
                            <div v-if="cliente.cep">
                                <dt class="text-sm font-medium text-gray-500">CEP</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ formatCep(cliente.cep) }}</dd>
                            </div>
                            <div v-if="!cliente.endereco && !cliente.bairro && !cliente.cidade">
                                <p class="text-sm text-gray-500">Nenhum endereço cadastrado</p>
                            </div>
                        </dl>
                    </Card>

                    <!-- Observações -->
                    <Card v-if="cliente.observacoes" title="Observações">
                        <p class="text-sm text-gray-900 whitespace-pre-wrap">{{ cliente.observacoes }}</p>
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
                                            cliente.ativo ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800',
                                        ]"
                                    >
                                        {{ cliente.ativo ? 'Ativo' : 'Inativo' }}
                                    </span>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Cadastrado em</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ formatDate(cliente.created_at) }}</dd>
                            </div>
                            <div v-if="cliente.updated_at !== cliente.created_at">
                                <dt class="text-sm font-medium text-gray-500">Última atualização</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ formatDate(cliente.updated_at) }}</dd>
                            </div>
                        </dl>
                    </Card>

                    <!-- Ações -->
                    <Card title="Ações">
                        <div class="space-y-2">
                            <Button
                                variant="primary"
                                class="w-full"
                                @click="editCliente"
                            >
                                Editar Cliente
                            </Button>
                            <Button
                                variant="danger"
                                class="w-full"
                                @click="confirmDelete"
                            >
                                Excluir Cliente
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
                        Tem certeza que deseja excluir o cliente
                        <span class="font-semibold text-gray-900">
                            "{{ cliente.nome }}"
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
    cliente: {
        type: Object,
        required: true,
    },
    modules: {
        type: Array,
        default: () => [],
    },
});

const { success, error } = useToast();

const formatCpf = (cpf) => {
    if (!cpf) return '-';
    return cpf.replace(/(\d{3})(\d{3})(\d{3})(\d{2})/, '$1.$2.$3-$4');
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

const editCliente = () => {
    router.visit(`/clientes/${props.cliente.id}/edit`);
};

const showDeleteModal = ref(false);

const confirmDelete = () => {
    showDeleteModal.value = true;
};

const executeDelete = () => {
    router.delete(`/clientes/${props.cliente.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            success('Cliente excluído com sucesso!');
            router.visit('/clientes');
        },
        onError: () => {
            error('Erro ao excluir cliente. Tente novamente.');
            showDeleteModal.value = false;
        },
    });
};

const cancelDelete = () => {
    showDeleteModal.value = false;
};

const goBack = () => {
    router.visit('/clientes');
};
</script>

