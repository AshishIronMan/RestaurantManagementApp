<script setup lang="ts">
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

interface MenuItem{
    id:number;
    name:string;
    slug:string;
    description:string;
    price:number;
    is_available:boolean;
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
        filters: {
            search: string | null;
        };
    }
>();

const search = ref(pageProps.props.filters.search ?? '');
const showModal = ref(false);
const form = useForm({
    name:'',
    description:'',
    price:0,
    is_available:false,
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
                @submit.prevent="form.post('/menu/items'),{
                    onSuccess:()=>{
                        showMessage('','Category Successfully Created')
                        form.reset();
                        closeModal();
                    }
                })">

            </form>



        </Modal>
    </AppLayout>


</template>
