<template>
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <!-- Left side - Search or title -->
            <div class="flex flex-1 items-center">
                <h2 class="text-lg font-semibold text-gray-900">
                    {{ pageTitle }}
                </h2>
            </div>

            <!-- Right side - User menu -->
            <div class="flex items-center gap-4">
                <!-- Tenant info -->
                <div v-if="tenant" class="hidden sm:block text-right">
                    <p class="text-sm font-medium text-gray-900">{{ tenant.name }}</p>
                    <p class="text-xs text-gray-500">
                        <span :class="tenant.active ? 'text-green-600' : 'text-red-600'">
                            {{ tenant.active ? 'Ativo' : 'Inativo' }}
                        </span>
                    </p>
                </div>

                <!-- User dropdown -->
                <div class="relative" v-click-outside="closeDropdown">
                    <button
                        @click="userMenuOpen = !userMenuOpen"
                        class="flex items-center gap-2 rounded-full bg-gray-100 p-2 hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    >
                        <div class="h-8 w-8 rounded-full bg-indigo-600 flex items-center justify-center">
                            <span class="text-sm font-medium text-white">
                                {{ userInitials }}
                            </span>
                        </div>
                        <span class="hidden sm:block text-sm font-medium text-gray-700">
                            {{ user?.name }}
                        </span>
                        <svg
                            class="h-4 w-4 text-gray-500"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Dropdown menu -->
                    <div
                        v-if="userMenuOpen"
                        class="absolute right-0 mt-2 w-48 rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none z-50"
                    >
                        <div class="py-1">
                            <a
                                href="#"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                                @click.prevent="goToProfile"
                            >
                                Meu Perfil
                            </a>
                            <a
                                href="#"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                                @click.prevent="goToSettings"
                            >
                                Configurações
                            </a>
                            <hr class="my-1 border-gray-200" />
                            <form @submit.prevent="logout">
                                <button
                                    type="submit"
                                    class="block w-full text-left px-4 py-2 text-sm text-red-700 hover:bg-gray-100"
                                >
                                    Sair
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
</template>

<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3';

const props = defineProps({
    user: {
        type: Object,
        required: true,
    },
    tenant: {
        type: Object,
        default: null,
    },
});

const page = usePage();
const userMenuOpen = ref(false);

const userInitials = computed(() => {
    if (!props.user?.name) return 'U';
    const names = props.user.name.split(' ');
    if (names.length >= 2) {
        return (names[0][0] + names[names.length - 1][0]).toUpperCase();
    }
    return props.user.name.substring(0, 2).toUpperCase();
});

const pageTitle = computed(() => {
    // Pode ser melhorado para pegar o título da página atual
    const url = page.url;
    if (url === '/dashboard') return 'Dashboard';
    if (url.startsWith('/cadastros')) return 'Cadastros';
    if (url.startsWith('/caixa')) return 'Caixa';
    if (url.startsWith('/estoque')) return 'Estoque';
    if (url.startsWith('/pedidos')) return 'Pedidos';
    if (url.startsWith('/pdv')) return 'PDV';
    if (url.startsWith('/fiscal')) return 'Fiscal';
    if (url.startsWith('/relatorios')) return 'Relatórios';
    if (url.startsWith('/configuracoes')) return 'Configurações';
    return 'Dashboard';
});

const closeDropdown = () => {
    userMenuOpen.value = false;
};

const goToProfile = () => {
    userMenuOpen.value = false;
    // router.visit('/profile');
};

const goToSettings = () => {
    userMenuOpen.value = false;
    router.visit('/configuracoes');
};

const logout = () => {
    router.post('/logout');
};

// Diretiva para fechar dropdown ao clicar fora
const vClickOutside = {
    mounted(el, binding) {
        el.clickOutsideEvent = (event) => {
            if (!(el === event.target || el.contains(event.target))) {
                binding.value();
            }
        };
        document.addEventListener('click', el.clickOutsideEvent);
    },
    unmounted(el) {
        document.removeEventListener('click', el.clickOutsideEvent);
    },
};
</script>

