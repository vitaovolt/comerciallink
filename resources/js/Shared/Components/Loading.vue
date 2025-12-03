<template>
    <div :class="containerClasses" role="status">
        <svg
            :class="spinnerClasses"
            fill="none"
            viewBox="0 0 24 24"
        >
            <circle
                class="opacity-25"
                cx="12"
                cy="12"
                r="10"
                stroke="currentColor"
                stroke-width="4"
            ></circle>
            <path
                class="opacity-75"
                fill="currentColor"
                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
            ></path>
        </svg>
        <span v-if="text" :class="textClasses">{{ text }}</span>
        <span v-if="!text" class="sr-only">Carregando...</span>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    size: {
        type: String,
        default: 'md',
        validator: (value) => ['xs', 'sm', 'md', 'lg', 'xl'].includes(value),
    },
    text: {
        type: String,
        default: '',
    },
    fullScreen: {
        type: Boolean,
        default: false,
    },
    color: {
        type: String,
        default: 'indigo',
        validator: (value) => ['indigo', 'white', 'gray'].includes(value),
    },
});

const containerClasses = computed(() => {
    const base = 'flex items-center justify-center';
    const fullScreenClass = props.fullScreen ? 'fixed inset-0 bg-white bg-opacity-75 z-50' : '';
    return `${base} ${fullScreenClass}`;
});

const spinnerClasses = computed(() => {
    const sizes = {
        xs: 'h-3 w-3',
        sm: 'h-4 w-4',
        md: 'h-8 w-8',
        lg: 'h-12 w-12',
        xl: 'h-16 w-16',
    };
    
    const colors = {
        indigo: 'text-indigo-600',
        white: 'text-white',
        gray: 'text-gray-600',
    };
    
    return `animate-spin ${sizes[props.size]} ${colors[props.color]}`;
});

const textClasses = computed(() => {
    const colors = {
        indigo: 'text-indigo-600',
        white: 'text-white',
        gray: 'text-gray-600',
    };
    
    return `ml-2 text-sm ${colors[props.color]}`;
});
</script>







