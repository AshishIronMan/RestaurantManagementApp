
<script setup lang="ts">
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
const isSidebarExpanded = ref(true);

import {
    LayoutDashboard,
    Tags,
    Utensils,
    ShoppingCart,
    Table,
    Users,
    UserCog,
    ChartNoAxesCombined,
    Settings,
    ChevronDown,
} from 'lucide-vue-next';

// Define the structure of a navigation item.
interface NavigationItem {
    label: string;
    href?: string;
    icon: typeof LayoutDashboard;
    children?: NavigationItem[];
}

// Controls whether the Menu dropdown is expanded.
const isMenuOpen = ref(true);

// Navigation items.
const navigationItems: NavigationItem[] = [

    {
        label: 'Restaurant',
        href: '/restaurant',
        icon: LayoutDashboard,
    },
    {
        label: 'Dashboard',
        href: '/dashboard',
        icon: LayoutDashboard,
    },
    {
        label: 'Menu',
        icon: Utensils,
        children: [
            {
                label: 'Menu Items',
                href: '/menu/items',
                icon: Utensils,
            },
            {
                label: 'Menu Categories',
                href: '/menu/categories',
                icon: Tags,
            },
        ],
    },
    {
        label: 'Orders',
        href: '/orders',
        icon: ShoppingCart,
    },
    {
        label: 'Tables',
        href: '/tables',
        icon: Table,
    },
    {
        label: 'Customers',
        href: '/customers',
        icon: Users,
    },
    {
        label: 'Staff',
        href: '/staff',
        icon: UserCog,
    },
    {
        label: 'Reports',
        href: '/reports',
        icon: ChartNoAxesCombined,
    },
    {
        label: 'Settings',
        href: '/settings',
        icon: Settings,
    },
];
</script>

<template>
    <nav class="flex flex-col gap-2 p-4">

        <!-- Loop through navigation items -->
        <div
            v-for="item in navigationItems"
            :key="item.label"
        >

            <!-- Parent item with children -->
            <template v-if="item.children">

                <button
                    type="button"
                    @click="isMenuOpen = !isMenuOpen"
                    class="flex w-full items-center gap-3 rounded-lg px-4 py-3
                           text-sm font-medium text-gray-600
                           transition-all duration-200
                           hover:bg-gray-100 hover:text-gray-900"
                >
                    <component
                        :is="item.icon"
                        :size="20"
                        :stroke-width="1.8"
                    />

                    <span>{{ item.label }}</span>

                    <ChevronDown
                        class="ml-auto transition-transform duration-200"
                        :class="{ 'rotate-180': isMenuOpen }"
                        :size="18"
                    />
                </button>

                <!-- Child navigation items -->
                <div
                    v-if="isMenuOpen"
                    class="ml-6 mt-1 flex flex-col gap-1 border-l border-gray-200 pl-4"
                >
                    <Link
                        v-for="child in item.children"
                        :key="child.href"
                        :href="child.href!"
                        class="rounded-lg px-4 py-2.5 text-sm text-gray-600
                               transition-all duration-200
                               hover:bg-gray-100 hover:text-gray-900"
                        :class="{
                            'bg-orange-100 text-orange-700':
                                $page.url === child.href
                        }"
                    >
                                <component
                        :is="child.icon"
                        :size="18"
                        :stroke-width="1.8"
                    />

                        {{ child.label }}
                    </Link>
                </div>

            </template>

            <!-- Normal navigation item -->
            <Link
                v-else
                :href="item.href!"
                class="flex items-center gap-3 rounded-lg px-4 py-3
                       text-sm font-medium text-gray-600
                       transition-all duration-200
                       hover:bg-gray-100 hover:text-gray-900"
                :class="{
                    'bg-orange-100 text-orange-700':
                        $page.url === item.href
                }"
            >
                <component
                    :is="item.icon"
                    :size="20"
                    :stroke-width="1.8"
                />

                <span>{{ item.label }}</span>
            </Link>

        </div>
    </nav>
</template>
