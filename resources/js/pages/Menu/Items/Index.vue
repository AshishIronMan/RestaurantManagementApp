<script setup lang="ts">
import { useForm, usePage, router } from '@inertiajs/vue3';
import type { PageProps } from '@inertiajs/core';
import { ref, watch } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import FormInput from '@/Components/Input.vue';
import FormButton from '@/Components/Button.vue';
import Modal from '@/Components/Modal.vue';
import SearchInput from '@/Components/SearchInput.vue';
import {useMessage} from '@/Composables/useMessage';
import Textarea from '@/Components/Textarea.vue';
import Select from '@/Components/Select.vue';
import Checkbox from '@/Components/Checkbox.vue';
import ImageUpload from '@/Components/Image.vue'

interface MenuItem{
    id:number;
    name:string;
    slug:string;
    description:string;
    price:number;
    is_available:boolean;
    is_taxable:boolean;
    image_path?:string;
}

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

const pageProps = usePage<
    PageProps & {
        menuItems: PaginatedMenuItems;
        categories:{id:number; name:string}[];
        filters: {
            search: string | null;
        };
    }
>();

const search = ref(pageProps.props.filters.search ?? '');
const showModal = ref(false);
const form = useForm({
    name:'',
    slug:'',
    description:'',
    price:0,
    is_available:false,
    is_taxable:false,
    menu_category_id:null,
    image: null as File | null,
});

const showAddItemModal = ()=>{
    showModal.value = true;

}

const closeModal = ()=>{
    showModal.value = false;
}




</script>

<template>
    <AppLayout>

        <!-- <Message
        v-if="showMessages"
        :title="messageText" :message="messageTitle" @close="closeMessage"></Message> -->
        <SearchInput v-model="search" />
        <div class="mt-8 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
                <div>

                    <h2 class="text-lg font-semibold text-gray-900">Menu Items</h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Manage your menu items here. You can add, edit, or delete items as needed. Use the search bar above to quickly find specific items by name or description.
                    </p>
                </div>
                <FormButton
                    variant="primary"
                    type="button"
                     @click="showAddItemModal"
                   >Add Item</FormButton>
            </div>

        </div>


        <Modal
            :show="showModal"
            :title="'Add New Menu Item'"
            @close="closeModal"

        >

            <form
                @submit.prevent="form.post('/menu/items', {
                    onSuccess: () => {
                        useMessage().showMessage('Success', 'Menu item added successfully!');
                        closeModal();
                        form.reset();
                    },
                })">

                <Select
                    v-model="form.menu_category_id"
                    :options="pageProps.props.categories.map(category => ({ value: category.id, label: category.name }))"
                    label="Category"
                    placeholder="Select a category"
                    :error="form.errors.menu_category_id"></Select>


                <FormInput
                    v-model="form.name"
                    name="name"
                    label="Item Name"
                    placeholder="Enter item name"
                    :error="form.errors.name"
                    />

                <!-- Slug -->
                <FormInput
                    v-model="form.slug"
                    label="Slug"
                    placeholder="e.g. appetizers"
                    :error="form.errors.slug"
                />
                <Textarea
                    v-model="form.description"
                    label="Description"
                    placeholder="Enter item description"
                    :error="form.errors.description"/>

                <FormInput
                    v-model="form.price"
                    label="Price"
                    placeholder="Enter item price"
                    :error="form.errors.price"/>

                <Checkbox
                    v-model="form.is_available"
                    label="Availability"
                    placeholder="Is the item available?"
                    :error="form.errors.is_available"/>

                <Checkbox
                    v-model="form.is_taxable"
                    label="Taxability"
                    placeholder="Is this item taxable?"
                    :error="form.errors.is_taxable"/>

                <ImageUpload
                    v-model="form.image"
                    label="Item Image"
                    placeholder="Upload an image for the item"
                    :error="form.errors.image"/>


                <div class="flex justify-end gap-3">
                    <FormButton
                        variant="secondary"
                        type="button"
                        @click="closeModal"
                        > Cancel </FormButton>

                    <FormButton
                        variant="primary"
                        type="submit"
                        >Submit</FormButton>
                </div>







            </form>




        </Modal>
    </AppLayout>


</template>
