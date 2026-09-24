<script setup lang="ts">
import { X } from 'lucide-vue-next';
defineProps<{
    title?: string
    message?: string
}>();
const emit = defineEmits<{
    close: [];
}>();
</script>

<template>
        <div
                class="flex items-start justify-between border-t border-b border-blue-500 bg-blue-100 px-4 py-3 text-blue-700"
                role="alert"
            >
                <div>
                    <p class="font-bold">{{ title }}</p>
                    <p class="text-sm">{{ message }}</p>
                </div>

                <button
                    type="button"
                    class="ml-4 rounded p-1 text-blue-700 transition hover:bg-blue-200 hover:text-blue-900"
                    aria-label="Close"
                    @click="emit('close')"
                >
                    <X :size="18" />
                </button>
        </div>


</template>
