<template>
    <div class="relative">
        <label
            v-if="label"
            :for="inputId"
            :class="[
                'block text-sm font-medium text-gray-700 mb-1',
                required && 'after:content-[\'*\'] after:ml-0.5 after:text-red-500',
            ]"
        >
            {{ label }}
        </label>
        
        <div class="relative">
            <!-- Prefix Icon/Slot -->
            <div v-if="$slots.prefix || prefixIcon" class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <slot name="prefix">
                    <component v-if="prefixIcon" :is="prefixIcon" class="h-5 w-5 text-gray-400" />
                </slot>
            </div>

            <!-- Input -->
            <input
                :id="inputId"
                :type="type"
                :value="modelValue"
                :placeholder="placeholder"
                :disabled="disabled"
                :readonly="readonly"
                :required="required"
                :min="min"
                :max="max"
                :step="step"
                :class="inputClasses"
                @input="handleInput"
                @blur="handleBlur"
                @focus="handleFocus"
            />

            <!-- Suffix Icon/Slot -->
            <div v-if="$slots.suffix || suffixIcon" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                <slot name="suffix">
                    <component v-if="suffixIcon" :is="suffixIcon" class="h-5 w-5 text-gray-400" />
                </slot>
            </div>
        </div>

        <!-- Error Message -->
        <p v-if="error" class="mt-1 text-sm text-red-600">
            {{ error }}
        </p>

        <!-- Helper Text -->
        <p v-if="helper && !error" class="mt-1 text-sm text-gray-500">
            {{ helper }}
        </p>
    </div>
</template>

<script setup>
import { computed, useSlots } from 'vue';

const props = defineProps({
    modelValue: {
        type: [String, Number],
        default: '',
    },
    type: {
        type: String,
        default: 'text',
    },
    label: {
        type: String,
        default: '',
    },
    placeholder: {
        type: String,
        default: '',
    },
    error: {
        type: String,
        default: '',
    },
    helper: {
        type: String,
        default: '',
    },
    disabled: {
        type: Boolean,
        default: false,
    },
    readonly: {
        type: Boolean,
        default: false,
    },
    required: {
        type: Boolean,
        default: false,
    },
    prefixIcon: {
        type: [String, Object],
        default: null,
    },
    suffixIcon: {
        type: [String, Object],
        default: null,
    },
    min: {
        type: [String, Number],
        default: null,
    },
    max: {
        type: [String, Number],
        default: null,
    },
    step: {
        type: [String, Number],
        default: null,
    },
    id: {
        type: String,
        default: '',
    },
});

const emit = defineEmits(['update:modelValue', 'blur', 'focus']);

const slots = useSlots();

const inputId = computed(() => props.id || `input-${Math.random().toString(36).substr(2, 9)}`);

const inputClasses = computed(() => {
    const base = 'block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm';
    const hasPrefix = props.prefixIcon || slots.prefix ? 'pl-10' : 'pl-3';
    const hasSuffix = props.suffixIcon || slots.suffix ? 'pr-10' : 'pr-3';
    const errorClass = props.error ? 'border-red-300 focus:border-red-500 focus:ring-red-500' : '';
    const disabledClass = props.disabled ? 'bg-gray-50 text-gray-500 cursor-not-allowed' : '';
    
    return `${base} ${hasPrefix} ${hasSuffix} ${errorClass} ${disabledClass}`;
});

const handleInput = (event) => {
    emit('update:modelValue', event.target.value);
};

const handleBlur = (event) => {
    emit('blur', event);
};

const handleFocus = (event) => {
    emit('focus', event);
};
</script>




