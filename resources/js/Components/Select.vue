<script setup lang="ts">
import { ChevronDown } from 'lucide-vue-next';

defineProps<{
    label?: string;
    modelValue: string | number | null;
    options: { value: string | number; label: string }[];
    placeholder?: string;
    error?: string;
}>();

defineEmits<{
    'update:modelValue': [value: string | number];
}>();
</script>

<template>
    <div :class="{ 'mb-5': label }">
        <label v-if="label" class="block text-sm font-medium text-gray-700">
            {{ label }}
        </label>

        <div class="relative" :class="{ 'mt-2': label }">
            <select
                :value="modelValue ?? ''"
                @change="$emit('update:modelValue', ($event.target as HTMLSelectElement).value === '' ? '' : Number(($event.target as HTMLSelectElement).value))"
                class="block w-full appearance-none rounded-xl border bg-white px-3 py-3 pr-10 text-sm shadow-sm outline-none transition hover:border-gray-400"
                :class="[
                    error
                        ? 'border-red-300 focus:border-red-500 focus:ring-2 focus:ring-red-500/20'
                        : 'border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20',
                    modelValue === null || modelValue === '' ? 'text-gray-400' : 'text-gray-900',
                ]"
            >
                <option value="" disabled>{{ placeholder ?? 'Select an option' }}</option>
                <option
                    v-for="option in options"
                    :key="option.value"
                    :value="option.value"
                >
                    {{ option.label }}
                </option>
            </select>

            <ChevronDown
                class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400"
            />
        </div>

        <p v-if="error" class="mt-1 text-sm text-red-600">
            {{ error }}
        </p>
    </div>
</template>
