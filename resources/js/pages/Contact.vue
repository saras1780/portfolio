<script setup>
import { Head } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
import { store } from '@/actions/App/Http/Controllers/ContactController';

const form = useForm({
    name: '',
    email: '',
    message: '',
});

const submit = () => {
    form.post(store(), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <Head title="Contact" />

    <div class="max-w-md mx-auto mt-10">
        <h1 class="text-2xl font-bold mb-6">Contactez-moi</h1>

        <form @submit.prevent="submit" class="space-y-4">
            <div>
                <label for="name" class="block text-sm font-medium">Nom</label>
                <input id="name" v-model="form.name" type="text" class="w-full mt-1 border rounded p-2" required />
                <div v-if="form.errors.name" class="text-red-500 text-sm mt-1">{{ form.errors.name }}</div>
            </div>

            <div>
                <label for="email" class="block text-sm font-medium">Email</label>
                <input id="email" v-model="form.email" type="email" class="w-full mt-1 border rounded p-2" required />
                <div v-if="form.errors.email" class="text-red-500 text-sm mt-1">{{ form.errors.email }}</div>
            </div>

            <div>
                <label for="message" class="block text-sm font-medium">Message</label>
                <textarea id="message" v-model="form.message" rows="4" class="w-full mt-1 border rounded p-2" required></textarea>
                <div v-if="form.errors.message" class="text-red-500 text-sm mt-1">{{ form.errors.message }}</div>
            </div>

            <button type="submit" :disabled="form.processing" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 disabled:opacity-50">
                Envoyer
            </button>

            <p v-if="form.recentlySuccessful" class="text-green-600 mt-2">Message envoyé avec succès !</p>
        </form>
    </div>
</template>
