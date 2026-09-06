<script setup lang='ts'>
defineProps<{
    label?:string,
    modelValue?:string,
    placeholder?:string,
    error?:string,
    rows?:number
}

>();

defineEmits<{
    'update:modelValue': [value: string];
}>();
</script>
<template>
    <div class ="mb-5">
        <label v-if="label" class="block text-sm font-medium text-gray-700">
            {{ label }}
        </label>
        <textarea
            :value="modelValue"
            :rows="rows ?? 3"
            :placeholder="placeholder"
            @input="
                $emit(
                    'update:modelValue',
                    ($event.target as HTMLTextAreaElement).value
                )
            "
            class="mt-2 block w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm shadow-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20"
        ></textarea>


        <p
            v-if="error"
            class="mt-1 text-sm text-red-600"
        >
            {{ error }}
        </p>
    </div>
</template>
