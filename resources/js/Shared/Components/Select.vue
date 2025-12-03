<template>
    <div class="relative">
        <label
            v-if="label"
            :for="selectId"
            :class="[
                'block text-sm font-medium text-gray-700 mb-1',
                required && 'after:content-[\'*\'] after:ml-0.5 after:text-red-500',
            ]"
        >
            {{ label }}
        </label>
        
        <select
            :id="selectId"
            :value="modelValue"
            :disabled="disabled"
            :required="required"
            :class="selectClasses"
            @change="handleChange"
            @blur="handleBlur"
            @focus="handleFocus"
        >
            <option v-if="placeholder" value="" disabled>{{ placeholder }}</option>
            <option
                v-for="option in options"
                :key="getOptionValue(option)"
                :value="getOptionValue(option)"
            >
                {{ getOptionLabel(option) }}
            </option>
        </select>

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
        type: [String, Number],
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
    options: {
        type: Array,
        required: true,
    },
    optionValue: {
        type: String,
        default: 'value',
    },
    optionLabel: {
        type: String,
        default: 'label',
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
    required: {
        type: Boolean,
        default: false,
    },
    id: {
        type: String,
        default: '',
    },
});

const emit = defineEmits(['update:modelValue', 'change', 'blur', 'focus']);

const selectId = computed(() => props.id || `select-${Math.random().toString(36).substr(2, 9)}`);

const selectClasses = computed(() => {
    const base = 'block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm';
    const errorClass = props.error ? 'border-red-300 focus:border-red-500 focus:ring-red-500' : '';
    const disabledClass = props.disabled ? 'bg-gray-50 text-gray-500 cursor-not-allowed' : '';
    
    return `${base} ${errorClass} ${disabledClass}`;
});

const getOptionValue = (option) => {
    if (typeof option === 'string' || typeof option === 'number') {
        return option;
    }
    return option[props.optionValue];
};

const getOptionLabel = (option) => {
    if (typeof option === 'string' || typeof option === 'number') {
        return option;
    }
    return option[props.optionLabel];
};

const handleChange = (event) => {
    emit('update:modelValue', event.target.value);
    emit('change', event);
};

const handleBlur = (event) => {
    emit('blur', event);
};

const handleFocus = (event) => {
    emit('focus', event);
};
</script>







