<script setup lang="ts">
import { useForm, usePage } from '@inertiajs/vue3';
import type { PageProps } from '@inertiajs/core';
import { ref } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import FormInput from '@/Components/Input.vue';
import FormButton from '@/Components/Button.vue';
import Modal from '@/Components/Modal.vue';
import SearchInput from '@/Components/SearchInput.vue';
import { useMessage } from '@/Composables/useMessage';
import Textarea from '@/Components/Textarea.vue';
import Select from '@/Components/Select.vue';
import Checkbox from '@/Components/Checkbox.vue';
import ImageUpload from '@/Components/Image.vue';
import { Pencil, Trash2 } from 'lucide-vue-next';
import Message from '@/Components/Message.vue';

// Shape of a menu item as sent from Laravel.
// Note: price arrives as a string because the column is decimal.
interface MenuItem {
    id: number;
    name: string;
    slug: string;
    description: string | null;
    price: string;
    is_available: boolean;
    is_taxable: boolean;
    image_path: string | null;
    sort_order: number;
    category: {
        id: number;
        name: string;
    };
}

// Laravel paginator structure for the items list.
interface PaginatedMenuItems {
    data: MenuItem[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number | null;
    to: number | null;
    links: {
        url: string | null;
        label: string;
        active: boolean;
    }[];
}

// Props sent from MenuItemController@index.
const pageProps = usePage<
    PageProps & {
        menuItems: PaginatedMenuItems;
        categories: { id: number; name: string }[];
        filters: {
            search: string | null;
        };
    }
>();

// Search keyword, initialized from the URL so a refresh keeps the filter.
const search = ref(pageProps.props.filters.search ?? '');

// Modal visibility, shared by add and edit modes.
const showModal = ref(false);

// TODO: confirm with the user, then send DELETE /menu/items/{id}.
const deleteItem = (item: MenuItem) => {
    console.log(item);
};



// Shared form state for creating and updating an item.
// Slug is intentionally absent: the backend generates it from the name.
const form = useForm({
    name: '',
    description: '',
    price: 0,
    is_available: true,
    is_taxable: true,
    menu_category_id: null as number | null,
    image: null as File | null,
});

// Form mode flags. Exactly one is true while the modal is open.
const addItem = ref(false);
const updateItem = ref(false);

// Close the modal without saving.
const closeModal = () => {
    showModal.value = false;
};


// ID of the item being edited. Null in add mode.
const editingItemId = ref<number | null>(null);

/**
 * Open the modal in add or edit mode.
 * Edit mode pre-fills the form from the selected item.
 */
const showForm = (edit: boolean, add: boolean, item?: MenuItem) => {
    showModal.value = true;
    addItem.value = add;
    updateItem.value = edit;

    if (updateItem.value && item) {
        editItem(item);
    } else {
        editingItemId.value = null;
        form.reset();
        form.clearErrors();
    }
};


// Format a price as currency, e.g. "21.50" -> $21.50.
// TODO: currency should come from the restaurant record once tenancy is wired.
const formatPrice = (price: string) =>
    new Intl.NumberFormat('en-CA', {
        style: 'currency',
        currency: 'CAD',
    }).format(Number(price));

// Copy an existing item into the form so it can be edited.
const editItem = (item: MenuItem) => {
    editingItemId.value = item.id;
    form.name = item.name;
    form.description = item.description ?? '';
    form.price = Number(item.price);
    form.is_available = item.is_available;
    form.is_taxable = item.is_taxable;
    form.menu_category_id = item.category.id;
    form.image = null;
    form.clearErrors();
};


/**
 * Submit to the correct endpoint based on mode:
 * add  -> POST /menu/items
 * edit -> PUT  /menu/items/{id}
 */
const submit = () => {
    if (addItem.value) {
        form.post('/menu/items', {
            onSuccess: () => {
                useMessage().showMessage('Success', 'Menu item added successfully!');
                closeModal();
                form.reset();
            },
        });
    } else {
        form.put(`/menu/items/${editingItemId.value}`, {
            onSuccess: () => {
                useMessage().showMessage('Success', 'Menu item updated successfully!');
                closeModal();
                form.reset();
            },
        });
    }
};
</script>

<template>
    <!-- <Message
v-if="useMessage().showMessage"
:messageTitle="useMessage().messageTitle" :messageText="useMessage().messageText" @close="useMessage().closeMessage"></Message> -->


    <AppLayout>
        <!-- Search filters the table by item name. -->
        <SearchInput v-model="search" />

        <!-- Items card: header, table and pagination live together. -->
        <div class="mt-8 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <!-- Card header with the Add Item action. -->
            <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">Menu Items</h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Manage dishes, prices and availability.
                    </p>
                </div>
                <FormButton variant="primary" type="button" @click="showForm(false, true)">
                    Add Item
                </FormButton>
            </div>

            <!-- Items table. -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Item</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Category</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Price</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Sort</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        <tr v-for="item in pageProps.props.menuItems.data" :key="item.id">
                            <!-- Item name with description below. -->
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ item.name }}</div>
                                <div v-if="item.description" class="text-xs text-gray-500">{{ item.description }}</div>
                            </td>

                            <!-- Category badge. -->
                            <td class="whitespace-nowrap px-6 py-4">
                                <span class="inline-flex rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-medium text-indigo-700">
                                    {{ item.category?.name ?? 'No category' }}
                                </span>
                            </td>

                            <!-- Price, right-aligned so numbers line up. -->
                            <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-semibold text-gray-900">
                                {{ formatPrice(item.price) }}
                            </td>

                            <!-- Availability badge. -->
                            <td class="whitespace-nowrap px-6 py-4">
                                <span
                                    class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium"
                                    :class="item.is_available ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600'"
                                >
                                    {{ item.is_available ? 'Available' : 'Not Available' }}
                                </span>
                            </td>

                            <!-- Display order within the category. -->
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">
                                {{ item.sort_order }}
                            </td>

                            <!-- Row actions. -->
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <FormButton variant="primary" type="button" @click="showForm(true, false, item)">
                                    <Pencil :size="16" />
                                    Edit
                                </FormButton>
                                <FormButton variant="danger" type="button" @click="deleteItem(item)">
                                    <Trash2 :size="16" />
                                    Delete
                                </FormButton>
                            </td>
                        </tr>

                        <!-- Empty state when there are no items to show. -->
                        <tr v-if="pageProps.props.menuItems.data.length === 0">
                            <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-500">
                                No menu items yet. Click Add Item to create your first one.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- One modal serves both add and edit; title follows the mode. -->
        <Modal
            :show="showModal"
            :title="updateItem ? 'Edit Menu Item' : 'Add New Menu Item'"
            @close="closeModal"
        >
            <form @submit.prevent="submit">
                <Select
                    v-model="form.menu_category_id"
                    :options="pageProps.props.categories.map(category => ({ value: category.id, label: category.name }))"
                    label="Category"
                    placeholder="Select a category"
                    :error="form.errors.menu_category_id"
                />

                <FormInput
                    v-model="form.name"
                    name="name"
                    label="Item Name"
                    placeholder="Enter item name"
                    :error="form.errors.name"
                />

                <Textarea
                    v-model="form.description"
                    label="Description"
                    placeholder="Enter item description"
                    :error="form.errors.description"
                />

                <FormInput
                    v-model="form.price"
                    label="Price"
                    placeholder="Enter item price"
                    :error="form.errors.price"
                />

                <Checkbox
                    v-model="form.is_available"
                    label="Availability"
                    placeholder="Is the item available?"
                    :error="form.errors.is_available"
                />

                <Checkbox
                    v-model="form.is_taxable"
                    label="Taxability"
                    placeholder="Is this item taxable?"
                    :error="form.errors.is_taxable"
                />

                <ImageUpload
                    v-model="form.image"
                    label="Item Image"
                    placeholder="Upload an image for the item"
                    :error="form.errors.image"
                />

                <div class="flex justify-end gap-3">
                    <FormButton variant="secondary" type="button" @click="closeModal">
                        Cancel
                    </FormButton>
                    <FormButton variant="primary" type="submit">
                        {{ updateItem ? 'Update' : 'Submit' }}
                    </FormButton>
                </div>
            </form>
        </Modal>
    </AppLayout>
</template>
