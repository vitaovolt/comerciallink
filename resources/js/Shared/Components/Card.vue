<template>
    <div :class="cardClasses">
        <!-- Header -->
        <div v-if="title || $slots.header" :class="headerClasses">
            <slot name="header">
                <h3 v-if="title" class="text-lg font-semibold text-gray-900">{{ title }}</h3>
                <p v-if="subtitle" class="mt-1 text-sm text-gray-500">{{ subtitle }}</p>
            </slot>
        </div>

        <!-- Content -->
        <div :class="contentClasses">
            <slot></slot>
        </div>

        <!-- Footer -->
        <div v-if="$slots.footer" :class="footerClasses">
            <slot name="footer"></slot>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    title: {
        type: String,
        default: '',
    },
    subtitle: {
        type: String,
        default: '',
    },
    padding: {
        type: String,
        default: 'md',
        validator: (value) => ['none', 'sm', 'md', 'lg'].includes(value),
    },
    shadow: {
        type: Boolean,
        default: true,
    },
    bordered: {
        type: Boolean,
        default: false,
    },
});

const cardClasses = computed(() => {
    const base = 'bg-white rounded-lg';
    const shadowClass = props.shadow ? 'shadow-sm' : '';
    const borderClass = props.bordered ? 'border border-gray-200' : '';
    return `${base} ${shadowClass} ${borderClass}`;
});

const headerClasses = computed(() => {
    const paddings = {
        none: '',
        sm: 'px-3 py-2',
        md: 'px-6 py-4',
        lg: 'px-8 py-6',
    };
    return `${paddings[props.padding]} border-b border-gray-200`;
});

const contentClasses = computed(() => {
    const paddings = {
        none: '',
        sm: 'p-3',
        md: 'p-6',
        lg: 'p-8',
    };
    return paddings[props.padding];
});

const footerClasses = computed(() => {
    const paddings = {
        none: '',
        sm: 'px-3 py-2',
        md: 'px-6 py-4',
        lg: 'px-8 py-6',
    };
    return `${paddings[props.padding]} border-t border-gray-200 bg-gray-50`;
});
</script>







