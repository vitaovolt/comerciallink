<template>
    <AuthenticatedLayout :modules="modules">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Editar Cliente</h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Edite as informações do cliente
                    </p>
                </div>
                <div class="flex gap-3">
                    <Button variant="ghost" @click="viewCliente">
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
                    <!-- Dados Pessoais -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Dados Pessoais</h3>
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <Input
                                v-model="form.nome"
                                label="Nome Completo"
                                placeholder="Digite o nome completo"
                                :error="form.errors.nome"
                                required
                            />

                            <Input
                                v-model="form.cpf"
                                label="CPF"
                                placeholder="000.000.000-00"
                                :error="form.errors.cpf"
                                maxlength="14"
                                @input="formatCpf"
                            />

                            <Input
                                v-model="form.email"
                                type="email"
                                label="Email"
                                placeholder="cliente@exemplo.com"
                                :error="form.errors.email"
                            />

                            <Input
                                v-model="form.telefone"
                                label="Telefone"
                                placeholder="(00) 00000-0000"
                                :error="form.errors.telefone"
                                maxlength="15"
                                @input="formatPhone"
                            />
                        </div>
                    </div>

                    <!-- Endereço -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Endereço</h3>
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <Input
                                    v-model="form.endereco"
                                    label="Logradouro"
                                    placeholder="Rua, Avenida, etc"
                                    :error="form.errors.endereco"
                                />
                            </div>

                            <Input
                                v-model="form.numero"
                                label="Número"
                                placeholder="123"
                                :error="form.errors.numero"
                            />

                            <Input
                                v-model="form.complemento"
                                label="Complemento"
                                placeholder="Apto, Bloco, etc"
                                :error="form.errors.complemento"
                            />

                            <Input
                                v-model="form.bairro"
                                label="Bairro"
                                placeholder="Nome do bairro"
                                :error="form.errors.bairro"
                            />

                            <Input
                                v-model="form.cep"
                                label="CEP"
                                placeholder="00000-000"
                                :error="form.errors.cep"
                                maxlength="9"
                                @input="formatCep"
                            />

                            <Input
                                v-model="form.cidade"
                                label="Cidade"
                                placeholder="Nome da cidade"
                                :error="form.errors.cidade"
                            />

                            <Select
                                v-model="form.estado"
                                label="Estado"
                                placeholder="Selecione o estado"
                                :options="estados"
                                option-value="value"
                                option-label="label"
                                :error="form.errors.estado"
                            />
                        </div>
                    </div>

                    <!-- Observações e Status -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Informações Adicionais</h3>
                        <div class="space-y-6">
                            <Textarea
                                v-model="form.observacoes"
                                label="Observações"
                                placeholder="Informações adicionais sobre o cliente"
                                :rows="4"
                                :error="form.errors.observacoes"
                            />

                            <div class="flex items-center">
                                <input
                                    id="ativo"
                                    v-model="form.ativo"
                                    type="checkbox"
                                    class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                                />
                                <label for="ativo" class="ml-2 block text-sm text-gray-900">
                                    Cliente ativo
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
import { onMounted } from 'vue';
import { useForm, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/Authenticated.vue';
import { Button, Input, Select, Textarea, Card } from '@/Shared/Components';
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

const form = useForm({
    nome: props.cliente?.nome || '',
    cpf: props.cliente?.cpf || '',
    email: props.cliente?.email || '',
    telefone: props.cliente?.telefone || '',
    endereco: props.cliente?.endereco || '',
    numero: props.cliente?.numero || '',
    complemento: props.cliente?.complemento || '',
    bairro: props.cliente?.bairro || '',
    cidade: props.cliente?.cidade || '',
    estado: props.cliente?.estado || '',
    cep: props.cliente?.cep || '',
    observacoes: props.cliente?.observacoes || '',
    ativo: props.cliente?.ativo ?? true,
});

const estados = [
    { value: 'AC', label: 'Acre' },
    { value: 'AL', label: 'Alagoas' },
    { value: 'AP', label: 'Amapá' },
    { value: 'AM', label: 'Amazonas' },
    { value: 'BA', label: 'Bahia' },
    { value: 'CE', label: 'Ceará' },
    { value: 'DF', label: 'Distrito Federal' },
    { value: 'ES', label: 'Espírito Santo' },
    { value: 'GO', label: 'Goiás' },
    { value: 'MA', label: 'Maranhão' },
    { value: 'MT', label: 'Mato Grosso' },
    { value: 'MS', label: 'Mato Grosso do Sul' },
    { value: 'MG', label: 'Minas Gerais' },
    { value: 'PA', label: 'Pará' },
    { value: 'PB', label: 'Paraíba' },
    { value: 'PR', label: 'Paraná' },
    { value: 'PE', label: 'Pernambuco' },
    { value: 'PI', label: 'Piauí' },
    { value: 'RJ', label: 'Rio de Janeiro' },
    { value: 'RN', label: 'Rio Grande do Norte' },
    { value: 'RS', label: 'Rio Grande do Sul' },
    { value: 'RO', label: 'Rondônia' },
    { value: 'RR', label: 'Roraima' },
    { value: 'SC', label: 'Santa Catarina' },
    { value: 'SP', label: 'São Paulo' },
    { value: 'SE', label: 'Sergipe' },
    { value: 'TO', label: 'Tocantins' },
];

// Formatar campos quando componente montar
onMounted(() => {
    if (form.cpf) {
        formatCpfValue();
    }
    if (form.telefone) {
        formatPhoneValue();
    }
    if (form.cep) {
        formatCepValue();
    }
});

const formatCpf = (event) => {
    let value = event.target.value.replace(/\D/g, '');
    if (value.length <= 11) {
        value = value.replace(/(\d{3})(\d)/, '$1.$2');
        value = value.replace(/(\d{3})(\d)/, '$1.$2');
        value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
        form.cpf = value;
    }
};

const formatCpfValue = () => {
    let value = form.cpf.replace(/\D/g, '');
    if (value.length === 11) {
        value = value.replace(/(\d{3})(\d)/, '$1.$2');
        value = value.replace(/(\d{3})(\d)/, '$1.$2');
        value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
        form.cpf = value;
    }
};

const formatPhone = (event) => {
    let value = event.target.value.replace(/\D/g, '');
    if (value.length <= 11) {
        if (value.length <= 10) {
            value = value.replace(/(\d{2})(\d)/, '($1) $2');
            value = value.replace(/(\d{4})(\d)/, '$1-$2');
        } else {
            value = value.replace(/(\d{2})(\d)/, '($1) $2');
            value = value.replace(/(\d{5})(\d)/, '$1-$2');
        }
        form.telefone = value;
    }
};

const formatPhoneValue = () => {
    let value = form.telefone.replace(/\D/g, '');
    if (value.length === 10 || value.length === 11) {
        if (value.length === 10) {
            value = value.replace(/(\d{2})(\d)/, '($1) $2');
            value = value.replace(/(\d{4})(\d)/, '$1-$2');
        } else {
            value = value.replace(/(\d{2})(\d)/, '($1) $2');
            value = value.replace(/(\d{5})(\d)/, '$1-$2');
        }
        form.telefone = value;
    }
};

const formatCep = (event) => {
    let value = event.target.value.replace(/\D/g, '');
    if (value.length <= 8) {
        value = value.replace(/(\d{5})(\d)/, '$1-$2');
        form.cep = value;
    }
};

const formatCepValue = () => {
    let value = form.cep.replace(/\D/g, '');
    if (value.length === 8) {
        value = value.replace(/(\d{5})(\d)/, '$1-$2');
        form.cep = value;
    }
};

const submit = () => {
    form.put(`/clientes/${props.cliente.id}`, {
        onSuccess: () => {
            success('Cliente atualizado com sucesso!');
        },
        onError: () => {
            error('Erro ao atualizar cliente. Verifique os dados e tente novamente.');
        },
    });
};

const viewCliente = () => {
    router.visit(`/clientes/${props.cliente.id}`);
};

const goBack = () => {
    router.visit('/clientes');
};
</script>




