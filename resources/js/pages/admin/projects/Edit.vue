<script setup>
import { Form, Head } from '@inertiajs/vue3';
import ProjectController from '@/actions/App/Http/Controllers/Admin/ProjectController';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { Textarea } from '@/components/ui/textarea';
import { index, edit } from '@/routes/admin/projects';
import RichTextEditor from '@/components/RichTextEditor.vue';

// defineOptions avec fonction fléchée pour accéder aux props (pageProps)
defineOptions({
    layout: (pageProps) => ({
        breadcrumbs: [
            { title: 'Projets', href: index() },
            { title: pageProps.project.title, href: edit(pageProps.project) },
        ],
    }),
});

defineProps({
    project: Object,
    tags: Array,
});
</script>

<template>
    <Head :title="'Modifier ' + project.title" />

    <div class="max-w-2xl p-6 md:p-10 mx-auto mt-8 bg-[#FBFCFF] border-2 border-[#161513] rounded-3xl shadow-[8px_8px_0px_0px_#161513]">
        <h1 class="mb-8 text-4xl font-vina tracking-wide uppercase text-[#AA5042]">Modifier le projet</h1>

        <!-- Wayfinder : ProjectController.update.form(project) ajoute automatiquement "?_method=PUT" à l'URL -->
        <Form
            v-bind="ProjectController.update.form(project)"
            v-slot="{ errors, processing, progress }"
            class="space-y-6 font-['Roboto',_sans-serif] font-light"
            novalidate
        >
            <div class="grid gap-2">
                <Label for="title" class="font-bold uppercase tracking-widest text-xs">Titre *</Label>
                <Input id="title" name="title" :default-value="project.title" class="border-2 border-[#161513] rounded-xl focus-visible:ring-[#E0A458]" />
                <InputError :message="errors.title" />
            </div>

            <div class="grid gap-2">
                <Label for="summary" class="font-bold uppercase tracking-widest text-xs">Résumé *</Label>
                <Textarea id="summary" name="summary" rows="3" :default-value="project.summary" class="border-2 border-[#161513] rounded-xl focus-visible:ring-[#E0A458] resize-none" />
                <InputError :message="errors.summary" />
            </div>

            <!-- CONTENU (Tiptap) -->
            <div class="grid gap-2">
                <Label class="font-bold uppercase tracking-widest text-xs">Contenu *</Label>
                <RichTextEditor
                    name="content"
                    label="Contenu du projet"
                    :default-value="project.content"
                />
                <InputError :message="errors.content" />
            </div>

            <div class="grid gap-2">
                <Label for="demo_url" class="font-bold uppercase tracking-widest text-xs">Lien de la démo</Label>
                <Input id="demo_url" name="demo_url" type="url" :default-value="project.demo_url" class="border-2 border-[#161513] rounded-xl focus-visible:ring-[#429EA6]" />
                <InputError :message="errors.demo_url" />
            </div>

            <div class="grid gap-2">
                <Label for="repo_url" class="font-bold uppercase tracking-widest text-xs">Lien du code</Label>
                <Input id="repo_url" name="repo_url" type="url" :default-value="project.repo_url" class="border-2 border-[#161513] rounded-xl focus-visible:ring-[#429EA6]" />
                <InputError :message="errors.repo_url" />
            </div>

            <!-- IMAGE DE COUVERTURE (AVEC APERÇU) -->
            <div class="grid gap-2">
                <Label for="cover" class="font-bold uppercase tracking-widest text-xs">Image de couverture</Label>

                <!-- Aperçu de l'image actuelle -->
                <div v-if="project.cover_url" class="mb-4 w-48 border-2 border-[#161513] rounded-xl overflow-hidden shadow-[4px_4px_0px_0px_#429EA6]">
                    <img :src="project.cover_url" alt="" class="w-full h-auto object-cover" />
                </div>

                <Input
                    id="cover"
                    name="cover"
                    type="file"
                    accept="image/*"
                    class="border-2 border-[#161513] rounded-xl focus-visible:ring-[#E0A458] file:mr-4 file:py-1 file:px-4 file:rounded-lg file:border-2 file:border-[#161513] file:text-xs file:font-bold file:uppercase file:bg-[#161513] file:text-[#FBFCFF] hover:file:bg-[#429EA6] cursor-pointer"
                />

                <!-- Barre de progression -->
                <progress
                    v-if="progress"
                    :value="progress.percentage"
                    max="100"
                    class="w-full h-3 mt-2 border-2 border-[#161513] rounded-full overflow-hidden [&::-webkit-progress-bar]:bg-[#FBFCFF] [&::-webkit-progress-value]:bg-[#E0A458] [&::-moz-progress-bar]:bg-[#E0A458]"
                >
                    {{ progress.percentage }} %
                </progress>

                <InputError :message="errors.cover" />
            </div>

            <fieldset class="grid gap-4 pt-4 border-t-2 border-[#161513]/10">
                <legend class="mb-4 font-bold uppercase tracking-widest text-sm text-[#429EA6]">Technologies</legend>

                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <Label
                        v-for="tag in tags"
                        :key="tag.id"
                        class="flex items-center gap-3 cursor-pointer p-3 border-2 border-[#161513]/20 rounded-xl hover:bg-[#E0A458]/10 transition-colors"
                    >
                        <!-- default-value à true si le tag.id est dans la liste project.tags -->
                        <Checkbox
                            name="tags[]"
                            :value="String(tag.id)"
                            :default-value="project.tags.includes(tag.id)"
                            class="border-[#161513]"
                        />
                        <span class="font-medium text-sm">{{ tag.name }}</span>
                    </Label>
                </div>

                <InputError :message="errors.tags" />
            </fieldset>

            <div class="pt-6">
                <Button
                    type="submit"
                    :disabled="processing"
                    class="w-full bg-[#E0A458] text-[#161513] font-bold uppercase tracking-wider text-sm px-6 py-6 border-2 border-[#161513] rounded-xl hover:bg-[#429EA6] transition-colors shadow-[4px_4px_0px_0px_#161513]"
                >
                    <Spinner v-if="processing" class="mr-2" />
                    Enregistrer les modifications
                </Button>
            </div>
        </Form>
    </div>
</template>
