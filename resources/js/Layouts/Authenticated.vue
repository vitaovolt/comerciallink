<template>
    <div class="min-h-screen bg-gray-50">
        <!-- Sidebar -->
        <Sidebar :current-route="currentRoute" />
        
        <!-- Main Content -->
        <div class="lg:pl-64">
            <!-- Header -->
            <Header :user="user" :tenant="tenant" />
            
            <!-- Page Content -->
            <main class="py-6">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <slot />
                </div>
            </main>
        </div>
        
        <!-- Toast Notifications -->
        <Toast />
    </div>
</template>

<script setup>
import { computed, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { useToast } from '@/Shared/Composables/useToast';
import Sidebar from '@/Shared/Components/Sidebar.vue';
import Header from '@/Shared/Components/Header.vue';
import Toast from '@/Shared/Components/Toast.vue';

const page = usePage();
const { success, error, warning, info } = useToast();

const user = computed(() => page.props.user);
const tenant = computed(() => page.props.tenant);
const currentRoute = computed(() => page.url);

// Observar mensagens flash do Laravel e exibir no Toast
watch(
    () => page.props.flash,
    (flash) => {
        if (flash) {
            if (flash.success) {
                success(flash.success);
            }
            if (flash.error) {
                error(flash.error);
            }
            if (flash.warning) {
                warning(flash.warning);
            }
            if (flash.info) {
                info(flash.info);
            }
        }
    },
    { immediate: true }
);
</script>

