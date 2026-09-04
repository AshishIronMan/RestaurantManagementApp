
<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import type { PageProps } from '@inertiajs/core';
interface Category {
    id: number;
    name: string;
    slug: string;
    description: string | null;
    is_active: boolean;
    sort_order: number;
}
const page = usePage<PageProps & {
    categories: Category[];
}>();
</script>

<template>
    <div>
        <h1>Menu Categories</h1>

        <p>
            Manage the categories used to organize your restaurant menu.
        </p>

        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Status</th>
                    <th>Sort Order</th>
                </tr>
            </thead>

            <tbody>
                <tr
                    v-for="category in page.props.categories"
                    :key="category.id"
                >
                    <td>{{ category.name }}</td>
                    <td>{{ category.slug }}</td>
                    <td>
                        {{ category.is_active ? 'Active' : 'Inactive' }}
                    </td>
                    <td>{{ category.sort_order }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
