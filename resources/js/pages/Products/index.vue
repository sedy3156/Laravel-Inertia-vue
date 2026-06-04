<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import PlaceholderPattern from '@/components/PlaceholderPattern.vue';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Produits',
                href: 'products',
            },
        ],
    },
});
defineProps({
    products: Array,
});

const form= useForm();
function deleteProduct(id) {
    if (confirm('Voulez-vous vraiment supprimer ce produit?')) {
        form.delete(`products/${id}`);
    }
}
</script>

<template>
    <Head title="Listes des produits" />

    <div
        class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
    >
        <div v-if="$page.props.flash.message" class="alert px-4 py-3 bg-green-500">
            {{ $page.props.flash.message }}
        </div>
        <div>
            <Link
                href="/products/create"
                class="rounded-lg bg-blue-500 px-3 py-2 text-white hover:bg-blue-700"
            >
                Ajouter un produit
            </Link>
        </div>
        <div
            class="bg-neutral-primary-soft rounded-base border-default relative overflow-x-auto border shadow-xs"
        >
            <table class="text-body w-full text-left text-sm rtl:text-right">
                <thead
                    class="text-body bg-neutral-secondary-soft rounded-base border-default border-b text-sm"
                >
                    <tr>
                        <th scope="col" class="px-6 py-3 font-medium">
                            ID
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium">
                            Product name
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium">Fournisseur</th>
                        <th scope="col" class="px-6 py-3 font-medium">
                            Category
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium">Price</th>
                        <th scope="col" class="px-6 py-3 font-medium">Stock</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(item, index) in products" :key="index">
                        <td class="px-6 py-4">
                            {{ item.id }}
                        </td>
                        <td class="px-6 py-4">{{ item.name }}</td>
                        <td class="px-6 py-4">{{ item.user['name'] }}</td>
                        <td class="px-6 py-4">{{ item.price }}</td>
                        <td class="px-6 py-4">{{ item.quantity }}</td>
                        <td class="px-6 py-4">
                            <div class="flex justify-start gap-2">
                                <Link
                                    :href="`/products/${item.id}/edit`"
                                    class="rounded-lg bg-yellow-500 px-3 py-2 text-white hover:bg-yellow-700"
                                >
                                    Modifier</Link
                                >

                                <button
                                    @click="deleteProduct(item.id)"
                                    method="delete"
                                    data="{{"
                                    _token:
                                    csrfToken
                                    }}
                                    class="rounded-lg bg-red-500 px-3 py-2 text-white hover:bg-red-700"
                                >
                                    Supprimer
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
