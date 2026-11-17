<script setup>
import { Head, Link, Form } from '@inertiajs/vue3';
import ProjectCard from '@/components/ProjectCard.vue';
import { about } from '@/routes';
import { store } from '@/actions/App/Http/Controllers/ContactController';

// Imports pour le formulaire
import ContactController from '@/actions/App/Http/Controllers/ContactController';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { Textarea } from '@/components/ui/textarea';

defineProps({
    author: String,
    projects: Array,
});

</script>

<template>
    <Head title="Accueil">
    <meta
        head-key="description"
        name="description"
        content="Portfolio de Sara Sambrée, développeuse web et webdesigner Néo-Brutaliste à Wavre."
    />
    </Head>

    <!-- HERO SECTION avec le fond quadrillé -->
    <section id="accueil" class="relative min-h-[90vh] flex flex-col justify-center items-center overflow-hidden border-b-2 border-brutal-dark dark:border-brutal-light py-20 px-6 font-roboto bg-[image:radial-gradient(#161513_1px,transparent_1px)] dark:bg-[image:radial-gradient(#FBFCFF_1px,transparent_1px)] [background-size:32px_32px]">

        <!-- Sticker 1 : Étoile tournante en haut à gauche -->
        <svg class="absolute top-16 left-8 md:left-24 w-16 h-16 text-brutal-yellow drop-shadow-[4px_4px_0px_#161513] animate-[spin_10s_linear_infinite]" fill="currentColor" viewBox="0 0 100 100" stroke="#161513" stroke-width="4">
            <path d="M50 5 L60 40 L95 50 L60 60 L50 95 L40 60 L5 50 L40 40 Z" />
        </svg>

        <!-- Typographie géante avec Vina Sans -->
        <div class="relative flex flex-col items-center font-vina tracking-wide text-[16vw] leading-[0.85] uppercase z-0 pointer-events-none select-none mt-10">

            <!-- Le texte principal rouge -->
            <span class="text-brutal-red z-20">PORTFOLIO</span>

            <!-- Le texte avec contour bleu, rempli avec la couleur de fond de la page -->
            <span class="text-brutal-light dark:text-brutal-dark z-10 -mt-[5vw]" style="-webkit-text-stroke: 2px #429EA6;">PORTFOLIO</span>

            <!-- Le texte avec contour jaune, rempli avec la couleur de fond de la page -->
            <span class="text-brutal-light dark:text-brutal-dark z-0 -mt-[5vw]" style="-webkit-text-stroke: 2px #E0A458;">PORTFOLIO</span>

        </div>

        <!-- Boîte de présentation transformée en "Post-it" -->
        <div class="relative z-20 mt-12 bg-brutal-yellow text-brutal-dark border-2 border-brutal-dark rounded-2xl p-8 md:p-12 max-w-xl text-center shadow-[8px_8px_0px_0px_#161513] rotate-[-2deg]">
            <!-- Le bout de "scotch" -->
            <div class="absolute -top-4 left-1/2 -translate-x-1/2 w-24 h-8 bg-white/40 border-2 border-brutal-dark rotate-3 backdrop-blur-sm shadow-sm"></div>

            <h1 class="text-3xl md:text-4xl font-vina tracking-wide mb-4 mt-2">Bienvenue sur le portfolio de {{ author }}</h1>
            <p class="text-lg font-bold opacity-90">Découvrez mes réalisations et mon parcours.</p>
        </div>

        <!-- Sticker 2 : Forme abstraite en bas à droite -->
        <svg class="absolute bottom-16 right-8 md:right-24 w-12 h-12 text-brutal-teal drop-shadow-[4px_4px_0px_#161513]" fill="currentColor" viewBox="0 0 24 24" stroke="#161513" stroke-width="1.5">
            <path d="M12 0L14.5 9.5L24 12L14.5 14.5L12 24L9.5 14.5L0 12L9.5 9.5L12 0Z"/>
        </svg>
    </section>

    <!-- BANDEAU DÉFILANT (Marquee) -->
    <div class="relative flex overflow-hidden border-b-2 border-brutal-dark dark:border-brutal-light bg-brutal-teal text-brutal-dark py-4 whitespace-nowrap z-10 font-vina uppercase text-2xl md:text-3xl tracking-widest shadow-[inset_0px_0px_10px_rgba(0,0,0,0.1)]">
        <div class="flex animate-marquee min-w-full">
            <span class="px-8">DEVELOPPEMENT WEB</span><span class="px-8 text-brutal-light">✦</span>
            <span class="px-8">WEBDESIGN</span><span class="px-8 text-brutal-light">✦</span>
            <span class="px-8">LARAVEL & VUE.JS</span><span class="px-8 text-brutal-light">✦</span>
            <span class="px-8">GRAPHISME</span><span class="px-8 text-brutal-light">✦</span>
        </div>
        <div class="flex animate-marquee min-w-full" aria-hidden="true">
            <span class="px-8">DEVELOPPEMENT WEB</span><span class="px-8 text-brutal-light">✦</span>
            <span class="px-8">WEBDESIGN</span><span class="px-8 text-brutal-light">✦</span>
            <span class="px-8">LARAVEL & VUE.JS</span><span class="px-8 text-brutal-light">✦</span>
            <span class="px-8">GRAPHISME</span><span class="px-8 text-brutal-light">✦</span>
        </div>
    </div>

    <!-- SECTION PROJETS -->
    <section id="projets" class="relative py-24 px-6 md:px-12 lg:px-24 border-b-2 border-brutal-dark dark:border-brutal-light font-roboto bg-[image:radial-gradient(#161513_1px,transparent_1px)] dark:bg-[image:radial-gradient(#FBFCFF_1px,transparent_1px)] [background-size:32px_32px]">
        <div class="flex items-center gap-4 mb-16 relative z-10">
            <!-- Fond blanc sous le titre pour contraster avec la grille -->
            <div class="bg-brutal-light dark:bg-brutal-dark p-4 rounded-2xl border-2 border-transparent flex items-center gap-4">
                <svg class="w-10 h-10 text-brutal-red drop-shadow-[2px_2px_0px_#161513]" fill="currentColor" viewBox="0 0 24 24" stroke="#161513" stroke-width="1.5"><path d="M12 0L14.5 9.5L24 12L14.5 14.5L12 24L9.5 14.5L0 12L9.5 9.5L12 0Z"/></svg>
                <h2 class="text-6xl md:text-7xl font-vina tracking-wide uppercase mt-2">Mes projets</h2>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 relative z-10">
            <ProjectCard
                v-for="project in projects"
                :key="project.slug"
                :project="project"
            />
        </div>

        <!-- <div class="mt-16 text-center relative z-10">
            <div class="relative inline-block">
                <div class="absolute -top-6 -right-6 bg-brutal-red text-brutal-light border-2 border-brutal-dark font-vina tracking-wide text-lg px-3 py-0.5 rounded-full rotate-12 shadow-[2px_2px_0px_0px_#161513] z-20">
                    VOIR TOUT !
                </div>
                <Link :href="projectsIndex()" class="inline-block bg-brutal-yellow text-brutal-dark font-bold uppercase tracking-wider text-sm px-8 py-4 border-2 border-brutal-dark rounded-xl hover:bg-brutal-teal transition-colors shadow-[6px_6px_0px_0px_#161513] relative z-10">
                    Tous les projets
                </Link>
            </div>
        </div> -->
    </section>

    <!-- SECTION PARCOURS -->
    <section id="a-propos" class="py-24 px-6 md:px-12 lg:px-24 bg-brutal-teal text-brutal-dark border-b-2 border-brutal-dark dark:border-brutal-light font-roboto overflow-hidden">
        <div class="relative max-w-4xl mx-auto bg-brutal-light border-2 border-brutal-dark rounded-3xl p-8 md:p-16 shadow-[12px_12px_0px_0px_#161513]">

            <!-- Sticker 3 : Étoile brutaliste derrière la section Parcours -->
            <svg class="absolute -top-10 -right-4 md:-right-10 w-24 h-24 text-brutal-yellow drop-shadow-[4px_4px_0px_#161513] animate-[spin_10s_linear_infinite]" viewBox="0 0 100 100" fill="currentColor" stroke="#161513" stroke-width="4">
                <path d="M50 5 L60 40 L95 50 L60 60 L50 95 L40 60 L5 50 L40 40 Z" />
            </svg>

            <h2 class="text-5xl md:text-6xl font-vina tracking-wide mb-8 uppercase text-brutal-red">Mon parcours</h2>

            <div class="space-y-6 text-lg font-light leading-relaxed">
                <p>Diplômée en webdesign, j'ai développé un œil attentif pour l'esthétique, l'ergonomie et la création d'interfaces utilisateur engageantes.</p>
                <p>Aujourd'hui, je poursuis mon évolution en tant qu'étudiante en développement web. Cette double casquette me permet de faire le pont entre la création visuelle et l'intégration technique.</p>

                <div class="pt-8">
                    <Link :href="about()" class="inline-block bg-brutal-red text-brutal-light font-bold uppercase tracking-wider px-8 py-4 border-2 border-brutal-dark rounded-xl hover:bg-brutal-dark hover:text-brutal-light transition-colors shadow-[4px_4px_0px_0px_#161513]">
                        Découvrir mes compétences
                    </Link>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION CONTACT -->
    <section id="contact" class="relative py-24 px-6 md:px-12 lg:px-24 font-roboto bg-[image:radial-gradient(#161513_1px,transparent_1px)] dark:bg-[image:radial-gradient(#FBFCFF_1px,transparent_1px)] [background-size:32px_32px]">

        <!-- Sticker Grosse flèche pointant vers le formulaire -->
        <svg class="absolute top-20 right-10 md:right-32 w-20 h-20 text-brutal-red drop-shadow-[4px_4px_0px_#161513] hidden md:block rotate-[-20deg]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="square">
            <path d="M12 5V19M12 19L5 12M12 19L19 12" />
        </svg>

        <!-- Titre -->
        <div class="flex items-center gap-4 mb-12 relative z-10">
            <div class="bg-brutal-light dark:bg-brutal-dark p-4 rounded-2xl flex items-center gap-4">
                <svg class="w-10 h-10 text-brutal-yellow drop-shadow-[2px_2px_0px_#161513]" fill="currentColor" viewBox="0 0 24 24" stroke="#161513" stroke-width="1.5"><path d="M12 0L14.5 9.5L24 12L14.5 14.5L12 24L9.5 14.5L0 12L9.5 9.5L12 0Z"/></svg>
                <h2 class="text-6xl md:text-7xl font-vina tracking-wide uppercase mt-2 text-brutal-dark dark:text-brutal-light">Contact</h2>
            </div>
        </div>

        <!-- Le formulaire Post-it Jaune Brutaliste -->
        <div class="relative z-10 w-full max-w-2xl bg-brutal-yellow text-brutal-dark border-2 border-brutal-dark p-8 md:p-12 rounded-3xl shadow-[8px_8px_0px_0px_#161513] rotate-[-1deg] mx-auto md:mx-0">

            <!-- Scotch décoratif -->
            <div class="absolute -top-4 left-1/2 -translate-x-1/2 w-24 h-8 bg-white/40 border-2 border-brutal-dark rotate-[3deg] backdrop-blur-sm shadow-sm"></div>

            <p class="text-xl font-bold mb-8">Vous avez une question ou une proposition de projet ? Laissez-moi un message.</p>

            <Form
                v-bind="ContactController.store.form()"
                :reset-on-success="['name', 'email', 'message']"
                v-slot="{ errors, processing }"
                class="space-y-6"
            >
                <div class="grid gap-2">
                    <Label for="name" class="font-bold uppercase tracking-widest text-sm">Nom</Label>
                    <Input id="name" name="name" autocomplete="name" class="border-2 border-brutal-dark rounded-xl shadow-[4px_4px_0px_0px_#161513] focus-visible:ring-brutal-red bg-brutal-light text-brutal-dark text-base h-12" />
                    <InputError :message="errors.name" />
                </div>

                <div class="grid gap-2">
                    <Label for="email" class="font-bold uppercase tracking-widest text-sm">Adresse e-mail</Label>
                    <Input id="email" name="email" type="email" autocomplete="email" class="border-2 border-brutal-dark rounded-xl shadow-[4px_4px_0px_0px_#161513] focus-visible:ring-brutal-red bg-brutal-light text-brutal-dark text-base h-12" />
                    <InputError :message="errors.email" />
                </div>

                <div class="grid gap-2">
                    <Label for="message" class="font-bold uppercase tracking-widest text-sm">Message</Label>
                    <Textarea id="message" name="message" rows="5" class="border-2 border-brutal-dark rounded-xl shadow-[4px_4px_0px_0px_#161513] focus-visible:ring-brutal-red bg-brutal-light text-brutal-dark text-base resize-none p-4" />
                    <InputError :message="errors.message" />
                </div>

                <div class="pt-4">
                    <Button type="submit" :disabled="processing" class="w-full bg-brutal-teal hover:bg-brutal-light text-brutal-dark font-bold uppercase tracking-widest border-2 border-brutal-dark rounded-xl shadow-[6px_6px_0px_0px_#161513] hover:translate-y-1 hover:shadow-[2px_2px_0px_0px_#161513] transition-all py-7 text-lg">
                        <Spinner v-if="processing" class="mr-2" />
                        Envoyer le message
                    </Button>
                </div>
            </Form>
        </div>
    </section>
</template>
