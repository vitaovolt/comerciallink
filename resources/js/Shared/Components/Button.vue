<template>
    <button
        :type="type"
        :disabled="disabled || loading"
        :class="buttonClasses"
        @click="handleClick"
    >
        <span v-if="loading" class="mr-2">
            <Loading size="sm" />
        </span>
        <slot name="icon" v-if="!loading && icon">
            <component :is="iconComponent" class="h-4 w-4" />
        </slot>
        <span v-if="$slots.default || label">
            <slot>{{ label }}</slot>
        </span>
    </button>
</template>

<script setup>
import { computed } from 'vue';
import Loading from './Loading.vue';

const props = defineProps({
    variant: {
        type: String,
        default: 'primary',
        validator: (value) => ['primary', 'secondary', 'success', 'danger', 'warning', 'info', 'ghost', 'outline'].includes(value),
    },
    size: {
        type: String,
        default: 'md',
        validator: (value) => ['xs', 'sm', 'md', 'lg', 'xl'].includes(value),
    },
    type: {
        type: String,
        default: 'button',
    },
    disabled: {
        type: Boolean,
        default: false,
    },
    loading: {
        type: Boolean,
        default: false,
    },
    label: {
        type: String,
        default: '',
    },
    icon: {
        type: String,
        default: null,
    },
    fullWidth: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['click']);

const buttonClasses = computed(() => {
    const base = 'inline-flex items-center justify-center font-medium rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 transition-colors duration-200';
    
    const variants = {
        primary: 'bg-indigo-600 text-white hover:bg-indigo-700 focus:ring-indigo-500 disabled:bg-indigo-300',
        secondary: 'bg-gray-600 text-white hover:bg-gray-700 focus:ring-gray-500 disabled:bg-gray-300',
        success: 'bg-green-600 text-white hover:bg-green-700 focus:ring-green-500 disabled:bg-green-300',
        danger: 'bg-red-600 text-white hover:bg-red-700 focus:ring-red-500 disabled:bg-red-300',
        warning: 'bg-yellow-600 text-white hover:bg-yellow-700 focus:ring-yellow-500 disabled:bg-yellow-300',
        info: 'bg-blue-600 text-white hover:bg-blue-700 focus:ring-blue-500 disabled:bg-blue-300',
        ghost: 'bg-transparent text-gray-700 hover:bg-gray-100 focus:ring-gray-500 disabled:text-gray-400',
        outline: 'border-2 border-gray-300 text-gray-700 hover:bg-gray-50 focus:ring-gray-500 disabled:border-gray-200 disabled:text-gray-400',
    };
    
    const sizes = {
        xs: 'px-2 py-1 text-xs',
        sm: 'px-3 py-1.5 text-sm',
        md: 'px-4 py-2 text-sm',
        lg: 'px-5 py-2.5 text-base',
        xl: 'px-6 py-3 text-base',
    };
    
    const width = props.fullWidth ? 'w-full' : '';
    const disabledClass = (props.disabled || props.loading) ? 'cursor-not-allowed opacity-50' : '';
    
    return `${base} ${variants[props.variant]} ${sizes[props.size]} ${width} ${disabledClass}`;
});

const iconComponent = computed(() => {
    // Por enquanto retorna null, pode ser expandido para usar ícones
    return null;
});

const handleClick = (event) => {
    if (!props.disabled && !props.loading) {
        emit('click', event);
    }
};
</script>







