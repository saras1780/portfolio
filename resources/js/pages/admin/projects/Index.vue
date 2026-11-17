<script setup>
import { Head, Link, Form } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { ArrowDown, ArrowUp } from '@lucide/vue';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { create, index, edit } from '@/routes/admin/projects';
import ProjectController from '@/actions/App/Http/Controllers/Admin/ProjectController';
import { Spinner } from '@/components/ui/spinner';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Projets', href: index() }],
    },
});

defineProps({
    projects: Array,
});
</script>

<template>
    <Head title="Projets" />

    <div class="space-y-4 p-4 font-['Roboto',_sans-serif]">
        <div class="flex items-center justify-between">
            <h1 class="text-3xl font-vina tracking-wide uppercase text-[#AA5042]">Projets</h1>

            <Button as-child class="bg-[#E0A458] text-[#161513] border-2 border-[#161513] hover:bg-[#429EA6] rounded-xl font-bold uppercase tracking-wider shadow-[2px_2px_0px_0px_#161513]">
                <Link :href="create()">Nouveau projet</Link>
            </Button>
        </div>

        <Table class="border-2 border-[#161513] bg-[#FBFCFF] rounded-xl overflow-hidden shadow-[4px_4px_0px_0px_#161513]">
            <TableHeader class="bg-[#161513] hover:bg-[#161513]">
                <TableRow>
                    <TableHead class="text-[#FBFCFF] font-bold uppercase tracking-widest text-xs w-24">Ordre</TableHead>
                    <TableHead class="text-[#FBFCFF] font-bold uppercase tracking-widest text-xs">État</TableHead>
                    <TableHead class="text-[#FBFCFF] font-bold uppercase tracking-widest text-xs">Titre</TableHead>
                    <TableHead class="text-[#FBFCFF] font-bold uppercase tracking-widest text-xs hidden md:table-cell">Adresse</TableHead>
                    <TableHead class="text-[#FBFCFF] font-bold uppercase tracking-widest text-xs text-right">Actions</TableHead>
                </TableRow>
            </TableHeader>
            <TableBody>
                <TableRow v-for="(project, position) in projects" :key="project.id" class="border-b-2 border-[#161513]/10">

                    <!-- 1. ORDRE -->
                    <TableCell class="flex gap-1 mt-2">
                        <Form v-bind="ProjectController.moveUp.form(project)">
                            <Button type="submit" variant="ghost" size="icon-sm" aria-label="Monter" :disabled="position === 0" class="hover:bg-[#E0A458]/20 rounded-md border-2 border-transparent hover:border-[#161513]">
                                <ArrowUp class="w-4 h-4 text-[#161513]" />
                            </Button>
                        </Form>
                        <Form v-bind="ProjectController.moveDown.form(project)">
                            <Button type="submit" variant="ghost" size="icon-sm" aria-label="Descendre" :disabled="position === projects.length - 1" class="hover:bg-[#E0A458]/20 rounded-md border-2 border-transparent hover:border-[#161513]">
                                <ArrowDown class="w-4 h-4 text-[#161513]" />
                            </Button>
                        </Form>
                    </TableCell>

                    <!-- 2. ÉTAT -->
                    <TableCell>
                        <Badge v-if="project.published_at" class="bg-[#429EA6] text-[#161513] border-2 border-[#161513] rounded-md font-bold uppercase tracking-wider shadow-[2px_2px_0px_0px_#161513]">Publié</Badge>
                        <Badge v-else variant="secondary" class="bg-gray-200 text-[#161513] border-2 border-[#161513] rounded-md font-bold uppercase tracking-wider shadow-[2px_2px_0px_0px_#161513] opacity-70">Brouillon</Badge>
                    </TableCell>

                    <!-- Titre & Slug -->
                    <TableCell class="font-bold text-[#161513]">{{ project.title }}</TableCell>
                    <TableCell class="hidden md:table-cell text-sm font-light">/projets/{{ project.slug }}</TableCell>

                    <TableCell class="text-right space-x-2">

                        <!-- PUBLIER / DÉPUBLIER -->
                        <Form v-bind="ProjectController.togglePublished.form(project)" class="inline-block mr-2">
                            <Button type="submit" variant="outline" size="sm" class="border-2 border-[#161513] rounded-lg text-xs font-bold uppercase tracking-wider shadow-[2px_2px_0px_0px_#161513] hover:bg-[#E0A458]">
                                {{ project.published_at ? 'Dépublier' : 'Publier' }}
                            </Button>
                        </Form>

                        <!-- MODIFIER -->
                        <Button as-child variant="outline" size="sm" class="border-2 border-[#161513] rounded-lg text-xs font-bold uppercase tracking-wider mr-2">
                            <Link :href="edit(project)">Modifier</Link>
                        </Button>

                        <!-- DIALOG DE SUPPRESSION (Code restauré) -->
                        <Dialog>
                            <DialogTrigger as-child>
                                <Button variant="destructive" size="sm" class="rounded-lg text-xs font-bold uppercase tracking-wider">
                                    Supprimer
                                </Button>
                            </DialogTrigger>

                            <DialogContent class="border-2 border-[#161513] rounded-2xl shadow-[8px_8px_0px_0px_#161513]">
                                <DialogHeader>
                                    <DialogTitle class="font-vina text-2xl uppercase">Supprimer ce projet ?</DialogTitle>
                                    <DialogDescription class="font-light text-sm pt-2">
                                        Êtes-vous sûr de vouloir supprimer définitivement le projet "<span class="font-bold text-[#AA5042]">{{ project.title }}</span>" ? Cette action est irréversible.
                                    </DialogDescription>
                                </DialogHeader>

                                <Form
                                    v-bind="ProjectController.destroy.form(project)"
                                    v-slot="{ processing }"
                                    class="mt-4"
                                >
                                    <DialogFooter class="gap-2 sm:gap-0">
                                        <DialogClose as-child>
                                            <Button type="button" variant="outline" class="border-2 border-[#161513] rounded-xl font-bold uppercase tracking-wider text-xs">
                                                Annuler
                                            </Button>
                                        </DialogClose>

                                        <Button type="submit" variant="destructive" :disabled="processing" class="rounded-xl font-bold uppercase tracking-wider text-xs">
                                            <Spinner v-if="processing" class="mr-2 h-4 w-4" />
                                            Confirmer
                                        </Button>
                                    </DialogFooter>
                                </Form>
                            </DialogContent>
                        </Dialog>

                    </TableCell>
                </TableRow>
            </TableBody>
        </Table>
    </div>
</template>
