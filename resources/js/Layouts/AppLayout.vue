<script setup lang="ts">
import Navigation from '@/Components/Navigation.vue';
import {useMessage} from '@/Composables/useMessage';
const { showMessages, messageTitle, messageText, closeMessage } = useMessage();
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

                <slot />
            </main>

        </div>
    </div>
</template>
