<template>
    <AuthenticatedLayout :modules="modules">
        <div class="space-y-6">
            <!-- Welcome Card -->
            <Card title="Dashboard" subtitle="Bem-vindo ao sistema">
                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-500">Bem-vindo,</p>
                        <p class="text-lg font-semibold">{{ user.name }}</p>
                    </div>
                    
                    <div v-if="tenant" class="mt-4 p-4 bg-gray-50 rounded-lg">
                        <p class="text-sm text-gray-500">Empresa</p>
                        <p class="text-lg font-semibold">{{ tenant.name }}</p>
                        <p class="text-sm text-gray-600 mt-2">
                            Status: 
                            <span :class="tenant.active ? 'text-green-600' : 'text-red-600'">
                                {{ tenant.active ? 'Ativo' : 'Inativo' }}
                            </span>
                        </p>
                    </div>
                </div>
            </Card>

            <!-- Status da Assinatura/Trial -->
            <Card title="Status da Assinatura">
                <SubscriptionStatus :subscription="subscription" :tenant="tenant" />
            </Card>

            <!-- Módulos Ativos -->
            <Card v-if="modules && modules.length > 0" title="Módulos Ativos">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <div
                        v-for="module in modules"
                        :key="module.id"
                        class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors"
                    >
                        <h3 class="font-medium text-gray-900">{{ module.name }}</h3>
                        <p class="text-sm text-gray-500 mt-1">{{ module.slug }}</p>
                    </div>
                </div>
            </Card>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/Authenticated.vue';
import { Card } from '@/Shared/Components';
import SubscriptionStatus from '@/Shared/Components/SubscriptionStatus.vue';

const page = usePage();

const props = defineProps({
    user: Object,
    tenant: Object,
    subscription: {
        type: Object,
        default: null,
    },
    modules: {
        type: Array,
        default: () => [],
    },
});

const modules = computed(() => props.modules || page.props.modules || []);
</script>

