<template>
    <div class="bg-gradient-to-r from-indigo-50 to-blue-50 border border-indigo-200 rounded-lg p-6">
        <div class="flex items-start justify-between">
            <div class="flex-1">
                <div class="flex items-center gap-3 mb-2">
                    <div :class="statusIconClasses">
                        <component :is="statusIcon" />
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ statusTitle }}</h3>
                        <p class="text-sm text-gray-600">{{ statusDescription }}</p>
                    </div>
                </div>

                <!-- Informações do Plano -->
                <div v-if="subscription" class="mt-4 space-y-2">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-600">Plano:</span>
                        <span class="font-medium text-gray-900">{{ subscription.plan || 'Básico' }}</span>
                    </div>
                    
                    <!-- Trial -->
                    <div v-if="subscription.is_on_trial && subscription.trial_ends_at" class="flex items-center justify-between text-sm">
                        <span class="text-gray-600">Trial até:</span>
                        <span class="font-medium" :class="trialDaysLeft <= 3 ? 'text-red-600' : 'text-gray-900'">
                            {{ formatDate(subscription.trial_ends_at) }}
                            <span v-if="trialDaysLeft > 0" class="ml-1 text-xs">
                                ({{ trialDaysLeft }} {{ trialDaysLeft === 1 ? 'dia restante' : 'dias restantes' }})
                            </span>
                        </span>
                    </div>
                    
                    <!-- Assinatura Ativa -->
                    <div v-if="subscription.is_active && !subscription.is_on_trial && subscription.expires_at" class="flex items-center justify-between text-sm">
                        <span class="text-gray-600">Válido até:</span>
                        <span class="font-medium text-gray-900">{{ formatDate(subscription.expires_at) }}</span>
                    </div>
                    
                    <!-- Assinatura Permanente -->
                    <div v-if="subscription.is_active && !subscription.expires_at" class="flex items-center justify-between text-sm">
                        <span class="text-gray-600">Status:</span>
                        <span class="font-medium text-green-600">Ativo (Permanente)</span>
                    </div>
                </div>

                <!-- Alerta de Trial Expirando -->
                <Alert
                    v-if="subscription && subscription.is_on_trial && trialDaysLeft <= 3 && trialDaysLeft > 0"
                    type="warning"
                    :dismissible="false"
                    class="mt-4"
                >
                    Seu período de trial expira em {{ trialDaysLeft }} {{ trialDaysLeft === 1 ? 'dia' : 'dias' }}. 
                    Assine um plano para continuar usando o sistema.
                </Alert>

                <!-- Alerta de Trial Expirado -->
                <Alert
                    v-if="subscription && subscription.is_on_trial && trialDaysLeft <= 0"
                    type="error"
                    :dismissible="false"
                    class="mt-4"
                >
                    Seu período de trial expirou. Assine um plano para continuar usando o sistema.
                </Alert>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, h } from 'vue';
import { Alert } from '@/Shared/Components';

const props = defineProps({
    subscription: {
        type: Object,
        default: null,
    },
    tenant: {
        type: Object,
        default: null,
    },
});

const statusTitle = computed(() => {
    if (!props.subscription) {
        return 'Sem Assinatura';
    }
    
    if (props.subscription.is_on_trial) {
        return 'Período de Trial';
    }
    
    if (props.subscription.is_active) {
        return 'Assinatura Ativa';
    }
    
    return 'Assinatura Inativa';
});

const statusDescription = computed(() => {
    if (!props.subscription) {
        return 'Nenhuma assinatura encontrada. Entre em contato com o suporte.';
    }
    
    if (props.subscription.is_on_trial) {
        return 'Você está utilizando o período de teste gratuito.';
    }
    
    if (props.subscription.is_active) {
        return 'Sua assinatura está ativa e você tem acesso completo ao sistema.';
    }
    
    return 'Sua assinatura está inativa. Renove para continuar usando.';
});

const statusIcon = computed(() => {
    if (!props.subscription || props.subscription.is_on_trial) {
        return () => h('svg', { class: 'h-6 w-6', fill: 'none', viewBox: '0 0 24 24', stroke: 'currentColor' }, [
            h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z' }),
        ]);
    }
    
    if (props.subscription.is_active) {
        return () => h('svg', { class: 'h-6 w-6', fill: 'none', viewBox: '0 0 24 24', stroke: 'currentColor' }, [
            h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z' }),
        ]);
    }
    
    return () => h('svg', { class: 'h-6 w-6', fill: 'none', viewBox: '0 0 24 24', stroke: 'currentColor' }, [
        h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z' }),
    ]);
});

const statusIconClasses = computed(() => {
    if (!props.subscription || props.subscription.is_on_trial) {
        return 'flex-shrink-0 h-10 w-10 rounded-full bg-yellow-100 flex items-center justify-center text-yellow-600';
    }
    
    if (props.subscription.is_active) {
        return 'flex-shrink-0 h-10 w-10 rounded-full bg-green-100 flex items-center justify-center text-green-600';
    }
    
    return 'flex-shrink-0 h-10 w-10 rounded-full bg-red-100 flex items-center justify-center text-red-600';
});

const trialDaysLeft = computed(() => {
    if (!props.subscription || !props.subscription.is_on_trial || !props.subscription.trial_ends_at) {
        return 0;
    }
    
    const endDate = new Date(props.subscription.trial_ends_at);
    const today = new Date();
    const diffTime = endDate - today;
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    
    return Math.max(0, diffDays);
});

const formatDate = (dateString) => {
    if (!dateString) return '';
    const date = new Date(dateString);
    return date.toLocaleDateString('pt-BR', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
    });
};
</script>







