<script setup lang="ts">
defineProps<{
    show:boolean;
    title?:string;
}>();

const emit = defineEmits<{
    close: [];
}>();

</script>
<template>
    <div
        v-if="show"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
        @click.self="emit('close')"
    >
        <div
            class="w-full max-w-lg rounded-xl bg-white shadow-xl"
        >
            <!-- Header -->
            <div
                class="flex items-center justify-between border-b border-gray-200 px-6 py-4"
            >
                <h2 class="text-lg font-semibold text-gray-900">
                    {{ title }}
                </h2>

                <button
                    type="button"
                    class="text-2xl leading-none text-gray-400 hover:text-gray-600"
                    @click="emit('close')"
                >
                    &times;
                </button>
            </div>

            <!-- Content -->
            <div class="p-6">
                <slot />
            </div>
        </div>
    </div>
</template>
