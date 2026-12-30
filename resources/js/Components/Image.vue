<script setup lang="ts">
defineProps<{
    label?: string;
    modelValue?: File | null;
    error?: string;
}>();

defineEmits<{
    'update:modelValue': [value: File | null];
}>();
</script>

<template>
    <div class="mb-5">
        <label class="block text-sm font-medium text-gray-700">
            {{ label }}
        </label>

        <input
            type="file"
            accept="image/*"
            class="mt-2 block w-full cursor-pointer rounded-lg border bg-white text-sm text-gray-500 shadow-sm outline-none transition file:mr-4 file:cursor-pointer file:border-0 file:bg-gray-50 file:px-3 file:py-2.5 file:text-sm file:font-medium file:text-gray-700 hover:file:bg-gray-100"
            :class="
                error
                    ? 'border-red-300 focus:border-red-500 focus:ring-2 focus:ring-red-500/20'
                    : 'border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20'
            "
            @change="$emit('update:modelValue', ($event.target as HTMLInputElement).files?.[0] ?? null)"
        />

        <p v-if="error" class="mt-1 text-sm text-red-600">
            {{ error }}
        </p>
    </div>
</template>
