<template>
    <!-- Mobile sidebar backdrop -->
    <div
        v-if="sidebarOpen"
        class="fixed inset-0 z-40 bg-gray-600 bg-opacity-75 lg:hidden"
        @click="sidebarOpen = false"
    ></div>

    <!-- Sidebar -->
    <div
        :class="[
            'fixed inset-y-0 left-0 z-50 w-64 bg-gray-900 transform transition-transform duration-300 ease-in-out lg:translate-x-0',
            sidebarOpen ? 'translate-x-0' : '-translate-x-full',
        ]"
    >
        <div class="flex h-full flex-col">
            <!-- Logo -->
            <div class="flex h-16 items-center justify-between px-4 border-b border-gray-800">
                <div class="flex items-center">
                    <h1 class="text-xl font-bold text-white">ComercialLink</h1>
                </div>
                <button
                    @click="sidebarOpen = false"
                    class="lg:hidden text-gray-400 hover:text-white"
                >
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 overflow-y-auto px-4 py-4">
                <ul class="space-y-1">
                    <!-- Dashboard -->
                    <li>
                        <a
                            :href="route('dashboard')"
                            :class="[
                                'group flex items-center px-3 py-2 text-sm font-medium rounded-md',
                                currentRoute === '/dashboard'
                                    ? 'bg-gray-800 text-white'
                                    : 'text-gray-300 hover:bg-gray-800 hover:text-white',
                            ]"
                        >
                            <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            Dashboard
                        </a>
                    </li>

                    <!-- Clientes (apenas se módulo cadastros estiver ativo) -->
                    <li v-if="isModuleActiveBySlug('cadastros')">
                        <a
                            href="/clientes"
                            :class="[
                                'group flex items-center px-3 py-2 text-sm font-medium rounded-md',
                                currentRoute.startsWith('/clientes')
                                    ? 'bg-gray-800 text-white'
                                    : 'text-gray-300 hover:bg-gray-800 hover:text-white',
                            ]"
                        >
                            <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            Clientes
                        </a>
                    </li>

                    <!-- Produtos (apenas se módulo cadastros estiver ativo) -->
                    <li v-if="isModuleActiveBySlug('cadastros')">
                        <a
                            href="/produtos"
                            :class="[
                                'group flex items-center px-3 py-2 text-sm font-medium rounded-md',
                                currentRoute.startsWith('/produtos')
                                    ? 'bg-gray-800 text-white'
                                    : 'text-gray-300 hover:bg-gray-800 hover:text-white',
                            ]"
                        >
                            <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            Produtos
                        </a>
                    </li>

                    <!-- Categorias (apenas se módulo cadastros estiver ativo) -->
                    <li v-if="isModuleActiveBySlug('cadastros')">
                        <a
                            href="/categorias"
                            :class="[
                                'group flex items-center px-3 py-2 text-sm font-medium rounded-md',
                                currentRoute.startsWith('/categorias')
                                    ? 'bg-gray-800 text-white'
                                    : 'text-gray-300 hover:bg-gray-800 hover:text-white',
                            ]"
                        >
                            <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                            Categorias
                        </a>
                    </li>

                    <!-- Fornecedores (apenas se módulo cadastros estiver ativo) -->
                    <li v-if="isModuleActiveBySlug('cadastros')">
                        <a
                            href="/fornecedores"
                            :class="[
                                'group flex items-center px-3 py-2 text-sm font-medium rounded-md',
                                currentRoute.startsWith('/fornecedores')
                                    ? 'bg-gray-800 text-white'
                                    : 'text-gray-300 hover:bg-gray-800 hover:text-white',
                            ]"
                        >
                            <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            Fornecedores
                        </a>
                    </li>

                    <!-- Estoque (apenas se módulo estoque estiver ativo) -->
                    <li v-if="isModuleActiveBySlug('estoque')">
                        <a
                            href="/estoque"
                            :class="[
                                'group flex items-center px-3 py-2 text-sm font-medium rounded-md',
                                currentRoute.startsWith('/estoque')
                                    ? 'bg-gray-800 text-white'
                                    : 'text-gray-300 hover:bg-gray-800 hover:text-white',
                            ]"
                        >
                            <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            Estoque
                        </a>
                    </li>

                    <!-- PDV (apenas se módulo pdv estiver ativo) -->
                    <li v-if="isModuleActiveBySlug('pdv')">
                        <a
                            href="/pdv"
                            :class="[
                                'group flex items-center px-3 py-2 text-sm font-medium rounded-md',
                                currentRoute.startsWith('/pdv')
                                    ? 'bg-gray-800 text-white'
                                    : 'text-gray-300 hover:bg-gray-800 hover:text-white',
                            ]"
                        >
                            <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            PDV
                        </a>
                    </li>

                    <!-- Módulos Ativos (excluindo os que já foram renderizados acima) -->
                    <template v-for="module in modules" :key="module.id">
                        <li v-if="!isFixedModule(module.slug)">
                            <a
                                :href="getModuleRoute(module.slug)"
                                :class="[
                                    'group flex items-center px-3 py-2 text-sm font-medium rounded-md',
                                    isModuleActive(module.slug)
                                        ? 'bg-gray-800 text-white'
                                        : 'text-gray-300 hover:bg-gray-800 hover:text-white',
                                ]"
                            >
                            <span
                                class="mr-3 h-5 w-5"
                                v-html="getModuleIcon(module.icon)"
                            ></span>
                                {{ module.name }}
                            </a>
                        </li>
                    </template>
                </ul>
            </nav>
        </div>
    </div>

    <!-- Mobile menu button -->
    <button
        @click="sidebarOpen = !sidebarOpen"
        class="fixed bottom-4 left-4 z-50 lg:hidden rounded-full bg-gray-900 p-3 text-white shadow-lg"
    >
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
    </button>
</template>

<script setup>
import { ref, computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

const page = usePage();

const props = defineProps({
    currentRoute: {
        type: String,
        default: '/',
    },
});

// Módulos ativos do tenant (vindos do HandleInertiaRequests)
const modules = computed(() => page.props.modules || []);

const sidebarOpen = ref(false);

// Verifica se um módulo está ativo pelo slug
const isModuleActiveBySlug = (slug) => {
    return modules.value.some(module => module.slug === slug);
};

// Verifica se a rota atual corresponde ao módulo
const isModuleActive = (slug) => {
    return props.currentRoute.startsWith(`/${slug}`);
};

// Verifica se é um módulo fixo (que já tem link próprio no sidebar)
const isFixedModule = (slug) => {
    const fixedModules = ['dashboard', 'cadastros', 'estoque', 'pdv'];
    return fixedModules.includes(slug);
};

const getModuleRoute = (slug) => {
    // Por enquanto, retorna rotas básicas
    // Futuramente, cada módulo terá suas próprias rotas
    const routes = {
        cadastros: '/clientes', // Redireciona para clientes como página inicial de cadastros
        caixa: '/caixa',
        estoque: '/estoque',
        pedidos: '/pedidos',
        pdv: '/pdv',
        fiscal: '/fiscal',
        relatorios: '/relatorios',
    };
    return routes[slug] || '#';
};

const getModuleIcon = (iconName) => {
    // Retorna um SVG simples baseado no nome do ícone
    const icons = {
        'user-group': `<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>`,
        'currency-dollar': `<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>`,
        'cube': `<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>`,
        'clipboard-document-list': `<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" /></svg>`,
        'shopping-cart': `<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>`,
        'document-text': `<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>`,
        'chart-bar': `<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>`,
    };
    
    return icons[iconName] || icons['document-text'];
};

// Helper para usar rotas do Laravel
const route = (name) => {
    // Por enquanto, retorna rotas simples
    const routes = {
        'dashboard': '/dashboard',
    };
    return routes[name] || `/${name}`;
};
</script>

