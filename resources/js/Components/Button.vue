<script setup lang="ts">
defineProps<{
    variant?: string;
    type?: 'button' | 'submit' | 'reset';
    disabled?: boolean;
}>();
</script>

<template>
    <button
        :type="type ?? 'button'"
        :disabled="disabled"
        class="rounded-lg px-4 py-2.5 text-sm font-semibold transition focus:outline-none focus:ring-2 focus:ring-offset-2"
        :class="{
            'bg-indigo-600 text-white hover:bg-indigo-700 focus:ring-indigo-500':
                variant === 'primary',

            'bg-gray-100 text-gray-700 hover:bg-gray-200 focus:ring-gray-500':
                variant === 'secondary',

            'bg-red-600 text-white hover:bg-red-700 focus:ring-red-500':
                variant === 'danger',
        }"
    >
        <slot />
    </button>
</template>
