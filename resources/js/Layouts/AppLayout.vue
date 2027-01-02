<script setup lang="ts">
import { watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import Navigation from '@/Components/Navigation.vue';
import { useMessage } from '@/Composables/useMessage';
import Message from '@/Components/Message.vue';

const { showMessages, messageTitle, messageText, closeMessage, showMessage } = useMessage();
const page = usePage();

// Show Laravel flash messages (success/error) as toasts.
watch(
    () => page.props.flash,
    (flash: any) => {
        if (flash?.success) showMessage('Success', flash.success);
        if (flash?.error) showMessage('Error', flash.error);
    },
    { deep: true }
);
</script>

<template>
    <div class="min-h-screen bg-gray-100">

        <!-- Top Bar -->
        <header class="flex h-16 items-center border-b border-gray-200 bg-white px-6">
            <h1 class="text-xl font-semibold text-gray-900">
                Restaurant Management System
            </h1>
        </header>

        <div class="flex">

            <!-- Sidebar -->
            <aside class="w-64 border-r border-gray-200 bg-white">
                <Navigation />
            </aside>

            <!-- Main Content -->
            <main class="flex-1 p-6">
                <Message
                    v-if="showMessages"
                    :title="messageTitle"
                    :message="messageText"
                    @close="closeMessage"
                />
                <slot />
            </main>

        </div>
    </div>
</template>
