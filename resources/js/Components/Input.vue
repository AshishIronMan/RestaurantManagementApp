<script setup lang="ts">
defineProps<{
    label?: string;
    modelValue: string|number;
    error?: string;
    type?: string;
    placeholder?: string;
}>();

defineEmits<{
    'update:modelValue': [value: string | number];
}>();
</script>

<template>
    <div class="mb-5">
        <label
            class="block text-sm font-medium text-gray-700"
        >
            {{ label }}
        </label>

        <input
            :value="modelValue"
            :type="type ?? 'text'"
            :placeholder="placeholder"
            @input="
                $emit(
                    'update:modelValue',type=='number'? Number(($event.target as HTMLInputElement).value) : ($event.target as HTMLInputElement).value
                )
            "
            class="mt-2 block w-full rounded-lg border px-3 py-2.5 text-sm shadow-sm outline-none transition"
            :class="
                error
                    ? 'border-red-300 focus:border-red-500 focus:ring-2 focus:ring-red-500/20'
                    : 'border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20'
            "
        />

        <p
            v-if="error"
            class="mt-1 text-sm text-red-600"
        >
            {{ error }}
        </p>
    </div>
</template>
