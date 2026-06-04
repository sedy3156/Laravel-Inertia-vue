<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { Label } from '@/components/ui/label';
import { Input } from '@/components/ui/input';
import { Button } from '@/components/ui/button';
import { dashboard } from '@/routes';
import InputError from '@/components/InputError.vue';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Modification du produit',
                href: '/products',
            },
        ],
    },
});

const props = defineProps({ errors: Object, product: Object });
const form = useForm({
    name: props.product.name,
    price: props.product.price,
    quantity: props.product.quantity,
});

const submit = () => {
    const res = form.put(`/products/${props.product.id}`);
    if (res) {
        form.reset();
    }
};
</script>

<template>
    <Head title="Dashboard" />
    <div v-if="$page.props.flash.message" class="alert">
        {{ $page.props.flash.message }}
    </div>
    <div
        class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
    >
        <h1>Ajouter un produit</h1>
        <div>
            <Link
                href="/products"
                class="cursor-pointer font-thin text-blue-300 italic hover:text-blue-100"
                >Retour a la liste</Link
            >
        </div>

        <form @submit.prevent="submit()" class="flex flex-col space-y-6">
            <div class="grid gap-2">
                <Label for="name">Nom du produit</Label>
                <Input
                    v-model="form.name"
                    id="name"
                    class="mt-1 block w-full"
                    name="name"
                    placeholder="Full name"
                />
                <InputError class="mt-2" :message="errors.name" />
            </div>

            <div class="grid gap-2">
                <Label for="price">Prix du produit</Label>
                <Input
                    v-model="form.price"
                    id="price"
                    type="number"
                    class="mt-1 block w-full"
                    name="price"
                    placeholder="Prix unitaire"
                />
                <InputError class="mt-2" :message="errors.price" />
            </div>

            <div class="grid gap-2">
                <Label for="quantity">Quantite</Label>
                <Input
                    v-model="form.quantity"
                    id="quantity"
                    type="number"
                    class="mt-1 block w-full"
                    name="quantity"
                    placeholder="Quantite en stock"
                />
                <InputError class="mt-2" :message="errors.quantity" />
            </div>
            <div class="flex items-center gap-4">
                <button type="submit" class="rounded bg-green-500 px-6 py-2">
                    Save
                </button>
            </div>
        </form>
    </div>
</template>
