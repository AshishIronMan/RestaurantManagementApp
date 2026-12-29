<script  setup lang="ts">
import { useForm, usePage, router } from '@inertiajs/vue3';
import type { PageProps } from '@inertiajs/core';
import { ref, watch } from 'vue';

import AppLayout from '@/Layouts/AppLayout.vue';

import FormInput from '@/Components/Input.vue';
import FormTextArea from '@/Components/Textarea.vue';
import FormCheckbox from '@/Components/Checkbox.vue';
import FormButton from '@/Components/Button.vue';
import Modal from '@/Components/Modal.vue';
import Message from '@/Components/Message.vue';
import SearchInput from '@/Components/SearchInput.vue';

import { Pencil, Trash2, Search, X } from 'lucide-vue-next';

interface Category {
    id: number;
    name: string;
    slug: string;
    description: string | null;
    is_active: boolean;
    sort_order: number;
}

interface PaginatedCategories {
    data: Category[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    next_page_url: string | null;
    prev_page_url: string | null;
}

const page = usePage<
    PageProps & {
        categories: PaginatedCategories;
        filters: {
            search: string | null;
        };
        title:'',
        message:''
    }
>();



const search = ref(page.props.filters.search ?? '');
const showAddModal = ref(false);
const showEditModal = ref(false);
const showDeleteModal = ref(false);
const showMessages = ref(false);
const messageTitle = ref('');
const messageText = ref('');

const form = useForm({
    id: 0,
    name: '',
    slug: '',
    description: '',
    is_active: true,
    sort_order: 0,
});

const showAddCategoryModal = () => {
    form.reset();
    showAddModal.value = true;
};
const closeModal = () => {
    showAddModal.value = false;
    showEditModal.value = false;
    showDeleteModal.value = false;
};

const closeMessage = () => {
    showMessages.value=false;
};

const editCategory = (category: Category) => {
    form.name = category.name;
    form.slug = category.slug.toLowerCase();
    form.description = category.description || '';
    form.is_active = category.is_active;
    form.sort_order = category.sort_order;
    form.id= category.id;
    showEditModal.value = true;
};

const deleteCategory = (category: Category) =>{
    showDeleteModal.value = true;
    form.name = category.name;
    form.slug = category.slug.toLowerCase();
    form.description = category.description || '';
    form.is_active = category.is_active;
    form.sort_order = category.sort_order;
    form.id= category.id;

};

const showMessage = (title?: string,message?: string)=>{
    showMessages.value=true;
    messageTitle.value = title ?? '';
    messageText.value = message ?? '';
};

let searchTimeout: ReturnType<typeof setTimeout> | undefined;

watch(search, (value) => {
    if (searchTimeout) {
        clearTimeout(searchTimeout);
    }

    searchTimeout = setTimeout(() => {
        router.get(
            '/menu/categories',
            { search: value },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
            }
        );
    }, 300);
});
</script>

<template>
        <AppLayout>

<SearchInput v-model="search" />

<Message
v-if="showMessages"
:title="messageText" :message="messageTitle" @close="closeMessage"></Message>

    <div>

        <!-- Categories Table -->
        <div
            class="mt-8 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm"
        >
<div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
    <div>
        <h2 class="text-lg font-semibold text-gray-900">
            Menu Categories
        </h2>

        <p class="mt-1 text-sm text-gray-500">
            Manage the categories available on your restaurant menu.
        </p>
    </div>

    <FormButton
        variant="primary"
        type="button"
        @click="showAddCategoryModal"
    >
        <span class="mr-1">+</span>
        Add Category
    </FormButton>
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
                            v-for="category in page.props.categories.data"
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
                                    @click="editCategory(category)"
                                >
                            <Pencil :size="16" />
                                    Edit
                                </FormButton>
                                <FormButton
                                    variant="danger"
                                    type="button"
                                    @click="deleteCategory(category)"
                                >
                            <Trash2 :size="16" />
                                    Delete
                                </FormButton>



                            </td>
                        </tr>

                         <Modal
                                    :show="showEditModal"
                                    title="Edit Menu Category"
                                    @close="closeModal">

                                <div class="mb-6 flex items-center justify-between">
                                <div>

                                    <form @submit.prevent="form.put(`/menu/categories/${form.id}`,{
                                        onSuccess:()=>{
                                                        showMessage('','Category Successfully Edited')
                                                        form.reset();
                                                        closeModal();
                                        }
                                    })">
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
                                                {{
                                                    form.processing
                                                        ? 'Updating...'
                                                        : 'Update Category'
                                                }}
                                            </FormButton>
                                        </div>
                                    </form>

                                </div>

                            </div>
                                </Modal>

                        <!-- Empty State -->
                        <tr
                            v-if="page.props.categories.data.length === 0"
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
          <div
                v-if="page.props.categories.last_page > 1"
                class="flex items-center justify-between border-t border-gray-200 px-6 py-4"
            >
                <div class="text-sm text-gray-500">
                    Page
                    <span class="font-medium text-gray-900">
                        {{ page.props.categories.current_page }}
                    </span>
                    of
                    <span class="font-medium text-gray-900">
                        {{ page.props.categories.last_page }}
                    </span>
                </div>

                <div class="flex items-center gap-2">
                    <a
                        v-if="page.props.categories.prev_page_url"
                        :href="page.props.categories.prev_page_url"
                        class="rounded-lg border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50"
                    >
                        ← Previous
                    </a>

                    <a
                        v-if="page.props.categories.next_page_url"
                        :href="page.props.categories.next_page_url"
                        class="rounded-lg border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50"
                    >
                        Next →
                    </a>
                </div>
            </div>
    </div>

    <!-- Create Category Modal -->
        <Modal
            :show="showAddModal"
            title="Create Menu Category"
            @close="closeModal"
        >
            <form
                @submit.prevent="
                    form.post('/menu/categories', {
                        onSuccess: () => {
                            showMessage('','Category Successfully Created')
                            form.reset();
                            closeModal();
                        },
                    })
                "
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

        <Modal
        :show="showDeleteModal"
        title="Delete Menu Category"
        @close="closeModal">
            Are you sure want to delete this ?

            <div class="">

            </div>
             <form @submit.prevent="form.delete(`/menu/categories/${form.id}`,{
                onSuccess:()=>{
                    showMessage('   ','Category Successfully deleted');
                    closeModal();
                    form.reset();
                }
             })">
            <FormButton
                variant="danger"
                type="submit"
            >
                Yes
            </FormButton>

            <FormButton
            variant="primary"
            @click="closeModal"
            >
                No
            </FormButton>
            </form>

        </Modal>

    </AppLayout>

</template>
