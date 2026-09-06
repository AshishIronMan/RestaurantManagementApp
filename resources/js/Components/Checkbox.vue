<script setup lang="ts">
defineProps<{
    label?: string;
    modelValue: boolean;
    error?: string;
}>();

defineEmits<{
    'update:modelValue': [value: boolean];
}>();
</script>

<template>
    <div class="mb-5">
        <label
            v-if="label"
            class="flex cursor-pointer items-center gap-3"
        >
            <input
                type="checkbox"
                :checked="modelValue"
                @change="
                    $emit(
                        'update:modelValue',
                        ($event.target as HTMLInputElement).checked
                    )
                "
                class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-2 focus:ring-indigo-500/20"
            />

            <span class="text-sm font-medium text-gray-700">
                {{ label }}
            </span>
        </label>

        <p
            v-if="error"
            class="mt-1.5 text-sm text-red-600"
        >
            {{ error }}
        </p>
    </div>
</template>
