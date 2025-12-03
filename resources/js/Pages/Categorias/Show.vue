<template>
    <AuthenticatedLayout :modules="modules">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-3">
                        <h1 class="text-2xl font-bold text-gray-900">{{ categoria.nome }}</h1>
                        <span
                            :class="[
                                'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                                categoria.ativo ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800',
                            ]"
                        >
                            {{ categoria.ativo ? 'Ativa' : 'Inativa' }}
                        </span>
                    </div>
                    <p class="mt-1 text-sm text-gray-500">
                        ID: {{ categoria.id }} | Cadastrada em {{ formatDate(categoria.created_at) }}
                    </p>
                </div>
                <div class="flex gap-3">
                    <Button variant="ghost" @click="editCategoria">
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
                                <dd class="mt-1 text-sm text-gray-900">{{ categoria.nome || '-' }}</dd>
                            </div>
                            <div v-if="categoria.slug">
                                <dt class="text-sm font-medium text-gray-500">Slug</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ categoria.slug }}</dd>
                            </div>
                            <div v-if="categoria.parent">
                                <dt class="text-sm font-medium text-gray-500">Categoria Pai</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    <a
                                        :href="`/categorias/${categoria.parent.id}`"
                                        class="text-indigo-600 hover:text-indigo-500"
                                    >
                                        {{ categoria.parent.nome }}
                                    </a>
                                </dd>
                            </div>
                            <div v-else>
                                <dt class="text-sm font-medium text-gray-500">Tipo</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        Categoria Principal
                                    </span>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Ordem</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ categoria.ordem || 0 }}</dd>
                            </div>
                        </dl>
                        <div v-if="categoria.descricao" class="mt-4">
                            <dt class="text-sm font-medium text-gray-500">Descrição</dt>
                            <dd class="mt-1 text-sm text-gray-900 whitespace-pre-wrap">{{ categoria.descricao }}</dd>
                        </div>
                    </Card>

                    <!-- Subcategorias -->
                    <Card v-if="categoria.children && categoria.children.length > 0" title="Subcategorias">
                        <div class="space-y-2">
                            <div
                                v-for="subcategoria in categoria.children"
                                :key="subcategoria.id"
                                class="flex items-center justify-between p-3 bg-gray-50 rounded-lg"
                            >
                                <div>
                                    <a
                                        :href="`/categorias/${subcategoria.id}`"
                                        class="text-sm font-medium text-gray-900 hover:text-indigo-600"
                                    >
                                        {{ subcategoria.nome }}
                                    </a>
                                    <p v-if="subcategoria.descricao" class="text-xs text-gray-500 mt-1">
                                        {{ subcategoria.descricao }}
                                    </p>
                                </div>
                                <span
                                    :class="[
                                        'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                                        subcategoria.ativo ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800',
                                    ]"
                                >
                                    {{ subcategoria.ativo ? 'Ativa' : 'Inativa' }}
                                </span>
                            </div>
                        </div>
                    </Card>

                    <!-- Produtos Associados -->
                    <Card v-if="categoria.produtos && categoria.produtos.length > 0" title="Produtos Associados">
                        <p class="text-sm text-gray-500 mb-4">
                            {{ categoria.produtos.length }} produto(s) associado(s) a esta categoria
                        </p>
                        <div class="space-y-2">
                            <div
                                v-for="produto in categoria.produtos.slice(0, 10)"
                                :key="produto.id"
                                class="flex items-center justify-between p-3 bg-gray-50 rounded-lg"
                            >
                                <div>
                                    <a
                                        :href="`/produtos/${produto.id}`"
                                        class="text-sm font-medium text-gray-900 hover:text-indigo-600"
                                    >
                                        {{ produto.nome }}
                                    </a>
                                </div>
                                <span
                                    :class="[
                                        'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                                        produto.ativo ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800',
                                    ]"
                                >
                                    {{ produto.ativo ? 'Ativo' : 'Inativo' }}
                                </span>
                            </div>
                            <div v-if="categoria.produtos.length > 10" class="text-sm text-gray-500 text-center pt-2">
                                ... e mais {{ categoria.produtos.length - 10 }} produto(s)
                            </div>
                        </div>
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
                                            categoria.ativo ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800',
                                        ]"
                                    >
                                        {{ categoria.ativo ? 'Ativa' : 'Inativa' }}
                                    </span>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Cadastrada em</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ formatDate(categoria.created_at) }}</dd>
                            </div>
                            <div v-if="categoria.updated_at !== categoria.created_at">
                                <dt class="text-sm font-medium text-gray-500">Última atualização</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ formatDate(categoria.updated_at) }}</dd>
                            </div>
                            <div v-if="categoria.children">
                                <dt class="text-sm font-medium text-gray-500">Subcategorias</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ categoria.children.length }}</dd>
                            </div>
                            <div v-if="categoria.produtos">
                                <dt class="text-sm font-medium text-gray-500">Produtos</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ categoria.produtos.length }}</dd>
                            </div>
                        </dl>
                    </Card>

                    <!-- Ações -->
                    <Card title="Ações">
                        <div class="space-y-2">
                            <Button
                                variant="primary"
                                class="w-full"
                                @click="editCategoria"
                            >
                                Editar Categoria
                            </Button>
                            <Button
                                variant="danger"
                                class="w-full"
                                @click="confirmDelete"
                                :disabled="categoria.children?.length > 0 || categoria.produtos?.length > 0"
                            >
                                Excluir Categoria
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
                        Tem certeza que deseja excluir a categoria
                        <span class="font-semibold text-gray-900">
                            "{{ categoria.nome }}"
                        </span>?
                    </p>
                    <p class="text-sm text-red-600">
                        Esta ação não pode ser desfeita.
                    </p>
                    <div v-if="categoria.children?.length > 0" class="p-3 bg-yellow-50 border border-yellow-200 rounded-md">
                        <p class="text-sm text-yellow-800">
                            ⚠️ Esta categoria possui {{ categoria.children.length }} subcategoria(s). Exclua-as primeiro.
                        </p>
                    </div>
                    <div v-if="categoria.produtos?.length > 0" class="p-3 bg-yellow-50 border border-yellow-200 rounded-md">
                        <p class="text-sm text-yellow-800">
                            ⚠️ Esta categoria possui {{ categoria.produtos.length }} produto(s) associado(s).
                        </p>
                    </div>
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
                            :disabled="categoria.children?.length > 0 || categoria.produtos?.length > 0"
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
    categoria: {
        type: Object,
        required: true,
    },
    modules: {
        type: Array,
        default: () => [],
    },
});

const { success, error } = useToast();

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

const editCategoria = () => {
    router.visit(`/categorias/${props.categoria.id}/edit`);
};

const showDeleteModal = ref(false);

const confirmDelete = () => {
    showDeleteModal.value = true;
};

const executeDelete = () => {
    router.delete(`/categorias/${props.categoria.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            success('Categoria excluída com sucesso!');
            router.visit('/categorias');
        },
        onError: (errors) => {
            const errorMessage = errors.message || 'Erro ao excluir categoria. Tente novamente.';
            error(errorMessage);
            showDeleteModal.value = false;
        },
    });
};

const cancelDelete = () => {
    showDeleteModal.value = false;
};

const goBack = () => {
    router.visit('/categorias');
};
</script>



