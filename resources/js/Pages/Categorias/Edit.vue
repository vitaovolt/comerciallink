<template>
    <AuthenticatedLayout :modules="modules">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Editar Categoria</h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Edite as informações da categoria
                    </p>
                </div>
                <div class="flex gap-3">
                    <Button variant="ghost" @click="viewCategoria">
                        Visualizar
                    </Button>
                    <Button variant="ghost" @click="goBack">
                        Voltar
                    </Button>
                </div>
            </div>

            <!-- Formulário -->
            <Card>
                <form @submit.prevent="submit" class="space-y-6">
                    <!-- Dados Básicos -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Dados Básicos</h3>
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <Input
                                    v-model="form.nome"
                                    label="Nome da Categoria"
                                    placeholder="Digite o nome da categoria"
                                    :error="form.errors.nome"
                                    required
                                />
                            </div>

                            <Input
                                v-model="form.slug"
                                label="Slug (URL amigável)"
                                placeholder="categoria-exemplo"
                                :error="form.errors.slug"
                                hint="Deixe em branco para gerar automaticamente"
                            />

                            <Select
                                v-model="form.parent_id"
                                label="Categoria Pai"
                                placeholder="Nenhuma (categoria principal)"
                                :options="categoriaPaiOptions"
                                option-value="id"
                                option-label="nome"
                                :error="form.errors.parent_id"
                            />

                            <Input
                                v-model="form.ordem"
                                type="number"
                                min="0"
                                label="Ordem"
                                placeholder="0"
                                :error="form.errors.ordem"
                                hint="Ordem de exibição (menor número aparece primeiro)"
                            />

                            <div class="sm:col-span-2">
                                <Textarea
                                    v-model="form.descricao"
                                    label="Descrição"
                                    placeholder="Descrição da categoria"
                                    :rows="3"
                                    :error="form.errors.descricao"
                                />
                            </div>

                            <div class="flex items-center">
                                <input
                                    id="ativo"
                                    v-model="form.ativo"
                                    type="checkbox"
                                    class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                                />
                                <label for="ativo" class="ml-2 block text-sm text-gray-900">
                                    Categoria ativa
                                </label>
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
    categoria: {
        type: Object,
        required: true,
    },
    categoriasPrincipais: {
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
    nome: props.categoria?.nome || '',
    slug: props.categoria?.slug || '',
    parent_id: props.categoria?.parent_id || null,
    ordem: props.categoria?.ordem ?? 0,
    descricao: props.categoria?.descricao || '',
    ativo: props.categoria?.ativo ?? true,
});

const categoriaPaiOptions = computed(() => {
    return [
        { id: null, nome: 'Nenhuma (categoria principal)' },
        ...props.categoriasPrincipais.map(cat => ({
            id: cat.id,
            nome: cat.nome,
        })),
    ];
});

const submit = () => {
    form.put(`/categorias/${props.categoria.id}`, {
        onSuccess: () => {
            success('Categoria atualizada com sucesso!');
        },
        onError: () => {
            error('Erro ao atualizar categoria. Verifique os dados e tente novamente.');
        },
    });
};

const viewCategoria = () => {
    router.visit(`/categorias/${props.categoria.id}`);
};

const goBack = () => {
    router.visit('/categorias');
};
</script>



