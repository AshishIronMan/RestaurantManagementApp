<script setup lang="ts">
import { useForm, usePage } from '@inertiajs/vue3';
import type { PageProps } from '@inertiajs/core';
import { ref } from 'vue';

import FormInput from '@/Components/Input.vue';
import FormTextArea from '@/Components/Textarea.vue';
import FormCheckbox from '@/Components/Checkbox.vue';
import FormButton from '@/Components/Button.vue';
import Modal from '@/Components/Modal.vue';

interface Category {
    id: number;
    name: string;
    slug: string;
    description: string | null;
    is_active: boolean;
    sort_order: number;
}

const page = usePage<
    PageProps & {
        categories: Category[];
    }
>();

const showAddModal = ref(false);
const showEditModal = ref(false);

const form = useForm({
    name: '',
    slug: '',
    description: '',
    is_active: true,
    sort_order: 0,
});

const closeModal = () => {
    showAddModal.value = false;
    showEditModal.value = false;
};
</script>

<template>
    <div>
        <!-- Page Header -->
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-4xl font-bold text-blue-600">
                    Menu Categories
                </h1>

                <p class="mt-2 text-sm text-gray-600">
                    Manage the categories used to organize your restaurant menu.
                </p>
            </div>

            <FormButton
                variant="primary"
                type="button"
                @click="showAddModal = true"
            >
                + Add Category
            </FormButton>
        </div>

        <!-- Create Category Modal -->
        <Modal
            :show="showAddModal"
            title="Create Menu Category"
            @close="closeModal"
        >
            <form
                @submit.prevent="form.post('/menu/categories')"
            >
                <!-- Name -->
                <FormInput
                    v-model="form.name"
                    label="Name"
                    placeholder="e.g. Appetizers"
                    :error="form.errors.name"
                />

                <!-- Slug -->
                <FormInput
                    v-model="form.slug"
                    label="Slug"
                    placeholder="e.g. appetizers"
                    :error="form.errors.slug"
                />

                <p class="mb-5 -mt-3 text-xs text-gray-500">
                    Used in URLs and should be lowercase.
                </p>

                <!-- Description -->
                <FormTextArea
                    v-model="form.description"
                    label="Description"
                    placeholder="Describe this menu category..."
                    :error="form.errors.description"
                />

                <!-- Active -->
                <FormCheckbox
                    v-model="form.is_active"
                    label="Active"
                    :error="form.errors.is_active"
                />

                <!-- Sort Order -->
                <FormInput
                    v-model="form.sort_order"
                    label="Sort Order"
                    type="number"
                    placeholder="0"
                    :error="form.errors.sort_order"
                />

                <!-- Actions -->
                <div class="flex justify-end gap-3">
                    <FormButton
                        variant="secondary"
                        type="button"
                        @click="closeModal"
                    >
                        Cancel
                    </FormButton>

                    <FormButton
                        variant="primary"
                        type="submit"
                        :disabled="form.processing"
                    >
                        {{ form.processing ? 'Creating...' : 'Create Category' }}
                    </FormButton>
                </div>
            </form>
        </Modal>

        <!-- Categories Table -->
        <div
            class="mt-8 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm"
        >
            <!-- Table Header -->
            <div class="border-b border-gray-200 px-6 py-4">
                <h2 class="text-lg font-semibold text-gray-900">
                    Menu Categories
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Manage the categories available on your restaurant menu.
                </p>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500"
                            >
                                Name
                            </th>

                            <th
                                class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500"
                            >
                                Slug
                            </th>

                            <th
                                class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500"
                            >
                                Status
                            </th>

                            <th
                                class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500"
                            >
                                Sort Order
                            </th>

                            <th
                                class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500"
                            >
                                Actions
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 bg-white">
                        <tr
                            v-for="category in page.props.categories"
                            :key="category.id"
                            class="transition hover:bg-gray-50"
                        >
                            <!-- Name -->
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">
                                    {{ category.name }}
                                </div>
                            </td>

                            <!-- Slug -->
                            <td class="whitespace-nowrap px-6 py-4">
                                <span class="text-sm text-gray-500">
                                    {{ category.slug }}
                                </span>
                            </td>

                            <!-- Status -->
                            <td class="whitespace-nowrap px-6 py-4">
                                <span
                                    class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium"
                                    :class="
                                        category.is_active
                                            ? 'bg-green-100 text-green-700'
                                            : 'bg-gray-100 text-gray-600'
                                    "
                                >
                                    {{
                                        category.is_active
                                            ? 'Active'
                                            : 'Inactive'
                                    }}
                                </span>
                            </td>

                            <!-- Sort Order -->
                            <td class="whitespace-nowrap px-6 py-4">
                                <span class="text-sm text-gray-700">
                                    {{ category.sort_order }}
                                </span>
                            </td>

                            <!-- Actions -->
                            <td
                                class="whitespace-nowrap px-6 py-4 text-right"
                            >
                                <FormButton
                                    variant="primary"
                                    type="button"
                                    @click="showEditModal=true"
                                >
                                    Edit
                                </FormButton>

                                <Modal
                                    :show="showEditModal"
                                    title="Edit Menu Category"
                                    @close="closeModal">
                                Edit modal content goes here
                                </Modal>
                            </td>
                        </tr>

                        <!-- Empty State -->
                        <tr
                            v-if="page.props.categories.length === 0"
                        >
                            <td
                                colspan="5"
                                class="px-6 py-10 text-center"
                            >
                                <p class="text-sm font-medium text-gray-900">
                                    No categories found
                                </p>

                                <p class="mt-1 text-sm text-gray-500">
                                    Click "Add Category" to create your first
                                    menu category.
                                </p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
