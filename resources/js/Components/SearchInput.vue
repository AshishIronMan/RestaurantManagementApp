<script setup lang="ts">
import { Search } from 'lucide-vue-next';

defineProps<{
    modelValue: string;
    placeholder?: string;
}>();

const emit = defineEmits<{
    'update:modelValue': [value: string];
}>();
</script>

<template>
    <div class="group relative w-full sm:max-w-sm">

        <!-- Search Icon -->
        <Search
            :size="19"
            :stroke-width="1.8"
            class="pointer-events-none absolute left-3.5 top-1/2
                   -translate-y-1/2 text-gray-400
                   transition-colors duration-200
                   group-focus-within:text-orange-500"
        />

        <!-- Search Input -->
        <input
            :value="modelValue"
            type="search"
            :placeholder="placeholder ?? 'Search...'"
            class="w-full rounded-xl border border-gray-200
                   bg-gray-50 py-3 pl-11 pr-4 text-sm
                   text-gray-900 placeholder:text-gray-400
                   outline-none transition-all duration-200
                   hover:border-gray-300 hover:bg-white
                   focus:border-orange-400 focus:bg-white
                   focus:ring-4 focus:ring-orange-100"
            @input="
                emit(
                    'update:modelValue',
                    ($event.target as HTMLInputElement).value
                )
            "
        />
    </div>
</template>
