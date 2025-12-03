<template>
    <AuthenticatedLayout :modules="modules">
        <div class="space-y-6">
            <!-- Header -->
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Configurações</h1>
                <p class="mt-1 text-sm text-gray-500">
                    Gerencie módulos ativos e personalizações do sistema
                </p>
            </div>

            <!-- Módulos -->
            <Card>
                <h3 class="text-lg font-medium text-gray-900 mb-4">Módulos do Sistema</h3>
                <p class="text-sm text-gray-500 mb-4">
                    Ative ou desative os módulos disponíveis para seu estabelecimento
                </p>
                
                <div class="space-y-3">
                    <div
                        v-for="module in modules"
                        :key="module.id"
                        class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:bg-gray-50"
                    >
                        <div class="flex items-center gap-3">
                            <div class="flex-shrink-0">
                                <span
                                    class="text-2xl"
                                    v-html="getModuleIcon(module.icon)"
                                ></span>
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-900">{{ module.name }}</h4>
                                <p class="text-sm text-gray-500">{{ module.description }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span
                                v-if="isModuleActive(module.id)"
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800"
                            >
                                Ativo
                            </span>
                            <span
                                v-else
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800"
                            >
                                Inativo
                            </span>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input
                                    type="checkbox"
                                    :checked="isModuleActive(module.id)"
                                    @change="toggleModule(module.id, $event.target.checked)"
                                    class="sr-only peer"
                                />
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                            </label>
                        </div>
                    </div>
                </div>
            </Card>

            <!-- Configurações do Módulo de Estoque -->
            <Card v-if="isModuleActiveBySlug('estoque')">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Configurações de Estoque</h3>
                <p class="text-sm text-gray-500 mb-4">
                    Personalize o comportamento do módulo de estoque
                </p>
                
                <div class="space-y-4">
                    <!-- Tipo de Estoque -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Tipo de Controle de Estoque
                        </label>
                        <p class="text-sm text-gray-500 mb-3">
                            Escolha o tipo de controle de estoque que melhor se adequa ao seu negócio
                        </p>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <!-- Estoque Comum -->
                            <div
                                @click="updateEstoqueTipo('comum')"
                                :class="[
                                    'p-4 border-2 rounded-lg cursor-pointer transition-all',
                                    estoqueTipo === 'comum'
                                        ? 'border-indigo-500 bg-indigo-50'
                                        : 'border-gray-200 hover:border-gray-300'
                                ]"
                            >
                                <div class="flex items-start gap-3">
                                    <input
                                        type="radio"
                                        :checked="estoqueTipo === 'comum'"
                                        @change="updateEstoqueTipo('comum')"
                                        class="mt-1"
                                    />
                                    <div class="flex-1">
                                        <h4 class="text-sm font-medium text-gray-900 mb-1">
                                            Estoque Comum
                                        </h4>
                                        <p class="text-xs text-gray-500">
                                            Controle simples de estoque com quantidade atual. Ideal para estabelecimentos que vendem produtos diretamente sem necessidade de reservas.
                                        </p>
                                        <ul class="mt-2 text-xs text-gray-600 space-y-1">
                                            <li>• Controle de quantidade atual</li>
                                            <li>• Movimentações de entrada/saída</li>
                                            <li>• Alertas de estoque mínimo</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- Estoque com Reservas -->
                            <div
                                @click="updateEstoqueTipo('reservado')"
                                :class="[
                                    'p-4 border-2 rounded-lg cursor-pointer transition-all',
                                    estoqueTipo === 'reservado'
                                        ? 'border-indigo-500 bg-indigo-50'
                                        : 'border-gray-200 hover:border-gray-300'
                                ]"
                            >
                                <div class="flex items-start gap-3">
                                    <input
                                        type="radio"
                                        :checked="estoqueTipo === 'reservado'"
                                        @change="updateEstoqueTipo('reservado')"
                                        class="mt-1"
                                    />
                                    <div class="flex-1">
                                        <h4 class="text-sm font-medium text-gray-900 mb-1">
                                            Estoque com Reservas
                                        </h4>
                                        <p class="text-xs text-gray-500">
                                            Controle avançado com estoque físico, reservado e disponível. Ideal para estabelecimentos que fazem pedidos e precisam reservar produtos antes da entrega.
                                        </p>
                                        <ul class="mt-2 text-xs text-gray-600 space-y-1">
                                            <li>• Estoque físico (quantidade real)</li>
                                            <li>• Estoque reservado (pedidos pendentes)</li>
                                            <li>• Estoque disponível (físico - reservado)</li>
                                            <li>• Sistema de reservas automático</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Aviso sobre mudança de tipo -->
                    <div v-if="estoqueTipo === 'reservado'" class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <div class="flex items-start">
                            <svg class="h-5 w-5 text-yellow-600 mt-0.5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <div>
                                <h4 class="text-sm font-medium text-yellow-800">
                                    Estoque com Reservas Ativado
                                </h4>
                                <p class="mt-1 text-sm text-yellow-700">
                                    Com este tipo de estoque, será necessário criar a tabela <code class="bg-yellow-100 px-1 rounded">estoques</code> com os campos físico, reservado e disponível. 
                                    Esta funcionalidade será implementada em breve conforme a documentação do sistema Sabor & Arte.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </Card>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/Authenticated.vue';
import { Card } from '@/Shared/Components';
import { useToast } from '@/Shared/Composables/useToast';

const { success, error } = useToast();

const props = defineProps({
    modules: {
        type: Array,
        default: () => [],
    },
    tenantModules: {
        type: Array,
        default: () => [],
    },
    estoqueTipo: {
        type: String,
        default: 'comum',
    },
    estoqueConfigs: {
        type: Array,
        default: () => [],
    },
});

const isModuleActive = (moduleId) => {
    const tenantModule = props.tenantModules.find(tm => tm.id === moduleId);
    return tenantModule?.active ?? false;
};

const isModuleActiveBySlug = (slug) => {
    const tenantModule = Object.values(props.tenantModules).find(tm => tm.slug === slug);
    return tenantModule?.active ?? false;
};

const toggleModule = (moduleId, active) => {
    router.post('/configuracoes/modulos/toggle', {
        module_id: moduleId,
        active: active,
    }, {
        preserveScroll: true,
        onSuccess: () => {
            success(`Módulo ${active ? 'ativado' : 'desativado'} com sucesso!`);
        },
        onError: () => {
            error('Erro ao alterar status do módulo. Tente novamente.');
        },
    });
};

const updateEstoqueTipo = (tipo) => {
    router.post('/configuracoes/estoque/tipo', {
        tipo: tipo,
    }, {
        preserveScroll: true,
        onSuccess: () => {
            success('Tipo de estoque atualizado com sucesso!');
        },
        onError: () => {
            error('Erro ao atualizar tipo de estoque. Tente novamente.');
        },
    });
};

const getModuleIcon = (iconName) => {
    const icons = {
        'user-group': `<svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>`,
        'currency-dollar': `<svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>`,
        'cube': `<svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>`,
        'clipboard-document-list': `<svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" /></svg>`,
        'shopping-cart': `<svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>`,
        'document-text': `<svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>`,
        'chart-bar': `<svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>`,
    };
    
    return icons[iconName] || icons['document-text'];
};
</script>

