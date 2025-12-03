<template>
    <div class="relative">
        <label
            v-if="label"
            :for="textareaId"
            :class="[
                'block text-sm font-medium text-gray-700 mb-1',
                required && 'after:content-[\'*\'] after:ml-0.5 after:text-red-500',
            ]"
        >
            {{ label }}
        </label>
        
        <textarea
            :id="textareaId"
            :value="modelValue"
            :placeholder="placeholder"
            :disabled="disabled"
            :readonly="readonly"
            :required="required"
            :rows="rows"
            :maxlength="maxlength"
            :class="textareaClasses"
            @input="handleInput"
            @blur="handleBlur"
            @focus="handleFocus"
        ></textarea>

        <!-- Character Count -->
        <div v-if="maxlength" class="mt-1 flex justify-between text-xs">
            <span></span>
            <span :class="characterCountClasses">
                {{ characterCount }} / {{ maxlength }}
            </span>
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
import { computed } from 'vue';

const props = defineProps({
    modelValue: {
        type: String,
        default: '',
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
    rows: {
        type: Number,
        default: 3,
    },
    maxlength: {
        type: Number,
        default: null,
    },
    id: {
        type: String,
        default: '',
    },
});

const emit = defineEmits(['update:modelValue', 'blur', 'focus']);

const textareaId = computed(() => props.id || `textarea-${Math.random().toString(36).substr(2, 9)}`);

const textareaClasses = computed(() => {
    const base = 'block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm';
    const errorClass = props.error ? 'border-red-300 focus:border-red-500 focus:ring-red-500' : '';
    const disabledClass = props.disabled ? 'bg-gray-50 text-gray-500 cursor-not-allowed' : '';
    
    return `${base} ${errorClass} ${disabledClass}`;
});

const characterCount = computed(() => {
    return props.modelValue?.length || 0;
});

const characterCountClasses = computed(() => {
    const isNearLimit = props.maxlength && characterCount.value > props.maxlength * 0.9;
    return isNearLimit ? 'text-yellow-600' : 'text-gray-500';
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







