<script setup>
import { Head } from '@inertiajs/vue3';

defineProps({
    project: Object,
});
</script>

<template>
    <Head :title="project.title">
    <meta
        head-key="description"
        name="description"
        :content="project.summary"
    />
    </Head>

    <!-- 1. FOND QUADRILLÉ (Ajout du radial-gradient en background) -->
    <article class="relative max-w-7xl mx-auto py-12 md:py-24 px-6 font-roboto text-brutal-dark dark:text-brutal-light bg-[image:radial-gradient(#161513_1px,transparent_1px)] dark:bg-[image:radial-gradient(#FBFCFF_1px,transparent_1px)] [background-size:32px_32px]">

        <!-- BOUTON RETOUR (Mis dans une petite boîte pour qu'il soit lisible sur le quadrillage) -->
        <div class="mb-12 relative z-10">
            <a href="/#projets" class="inline-flex items-center gap-2 font-bold uppercase tracking-wider text-sm hover:text-brutal-red transition-colors bg-brutal-light dark:bg-brutal-dark p-2 pr-4 rounded-xl border-2 border-transparent hover:border-brutal-dark dark:hover:border-brutal-light">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                Retour aux projets
            </a>
        </div>

        <!-- GRILLE EN DEUX COLONNES -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start relative z-10">

            <!-- COLONNE GAUCHE : Titre et Image -->
            <div class="lg:col-span-5 space-y-8 lg:sticky lg:top-24 relative">

                <!-- 2. STICKER ÉTOILE TOURNANTE -->
                <svg class="absolute -top-10 -left-6 md:-left-10 w-24 h-24 text-brutal-yellow drop-shadow-[4px_4px_0px_#161513] animate-[spin_10s_linear_infinite] z-[-1]" viewBox="0 0 100 100" fill="currentColor" stroke="#161513" stroke-width="4">
                    <path d="M50 5 L60 40 L95 50 L60 60 L50 95 L40 60 L5 50 L40 40 Z" />
                </svg>

                <h1 class="relative font-vina text-6xl md:text-7xl lg:text-8xl uppercase tracking-wide text-brutal-red dark:text-brutal-yellow leading-none text-left">
                    <!-- Fond blanc sous le texte pour le détacher du quadrillage -->
                    <span class="bg-brutal-light dark:bg-brutal-dark px-2 rounded-lg leading-tight">{{ project.title }}</span>
                </h1>

                <div v-if="project.cover_url" class="relative border-2 border-brutal-dark dark:border-brutal-light rounded-3xl overflow-hidden shadow-[12px_12px_0px_0px_#161513] dark:shadow-[12px_12px_0px_0px_#429EA6] bg-brutal-light">

                    <!-- 3. BADGE "FOCUS" INCLINÉ SUR L'IMAGE -->
                    <div class="absolute top-4 right-4 bg-brutal-red text-brutal-light border-2 border-brutal-dark font-vina tracking-wide text-2xl px-5 py-1 rounded-full rotate-6 shadow-[4px_4px_0px_0px_#161513] z-10">
                        FOCUS
                    </div>

                    <img :src="project.cover_url" alt="" width="1200" height="675" class="w-full h-auto object-cover aspect-video" />
                </div>
            </div>

            <!-- COLONNE DROITE : Infos et Contenu riche -->
            <div class="lg:col-span-7 space-y-10">

                <!-- 4. RÉSUMÉ FAÇON "POST-IT" -->
                <div class="relative bg-brutal-yellow text-brutal-dark border-2 border-brutal-dark p-6 rounded-2xl shadow-[6px_6px_0px_0px_#161513] rotate-[-1deg] mt-4">
                    <!-- Effet de "scotch" en haut du post-it -->
                    <div class="absolute -top-3 left-1/2 -translate-x-1/2 w-16 h-6 bg-white/40 border-2 border-brutal-dark rotate-3 backdrop-blur-sm shadow-sm"></div>

                    <p class="text-xl md:text-2xl font-bold opacity-90 leading-relaxed text-left relative z-10">
                        {{ project.summary }}
                    </p>
                </div>

                <!-- ÉTIQUETTES (TAGS) -->
                <ul v-if="project.tags && project.tags.length" class="flex flex-wrap justify-start gap-3">
                    <li v-for="tag in project.tags" :key="tag" class="bg-brutal-dark text-brutal-light border-2 border-brutal-dark px-4 py-2 rounded-xl font-bold text-xs shadow-[4px_4px_0px_0px_#E0A458] uppercase tracking-wider">
                        {{ tag }}
                    </li>
                </ul>

                <!-- BOUTONS DÉMO & CODE -->
                <div class="flex flex-wrap justify-start gap-4">
                    <a v-if="project.demo_url" :href="project.demo_url" target="_blank" class="inline-block bg-brutal-teal text-brutal-dark font-bold uppercase tracking-wider text-sm px-8 py-4 border-2 border-brutal-dark rounded-xl hover:bg-brutal-yellow transition-colors shadow-[4px_4px_0px_0px_#161513]">
                        Voir la démo
                    </a>
                    <a v-if="project.repo_url" :href="project.repo_url" target="_blank" class="inline-block bg-brutal-light dark:bg-brutal-dark text-brutal-dark dark:text-brutal-light font-bold uppercase tracking-wider text-sm px-8 py-4 border-2 border-brutal-dark dark:border-brutal-light rounded-xl hover:bg-brutal-dark hover:text-brutal-light dark:hover:bg-brutal-light dark:hover:text-brutal-dark transition-colors shadow-[4px_4px_0px_0px_#161513] dark:shadow-[4px_4px_0px_0px_#FBFCFF]">
                        Code source
                    </a>
                </div>

                <!-- CONTENU RICHE -->
                <div class="relative bg-brutal-light dark:bg-brutal-dark border-2 border-brutal-dark dark:border-brutal-light rounded-3xl p-8 md:p-12 shadow-[12px_12px_0px_0px_#161513] dark:shadow-[12px_12px_0px_0px_#AA5042]">

                    <!-- 5. GROSSE FLÈCHE GÉOMÉTRIQUE POINTANT LE TEXTE -->
                    <svg class="absolute -top-10 -left-6 w-20 h-20 text-brutal-teal drop-shadow-[4px_4px_0px_#161513] hidden md:block rotate-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="square">
                        <path d="M12 5V19M12 19L5 12M12 19L19 12" />
                    </svg>

                    <div class="prose max-w-none dark:prose-invert font-light text-lg
                                prose-headings:font-vina prose-headings:uppercase prose-headings:tracking-wide
                                prose-h2:text-5xl prose-h2:text-brutal-red prose-h2:mt-4
                                prose-h3:text-4xl prose-h3:text-brutal-teal
                                prose-a:text-brutal-teal prose-a:font-bold hover:prose-a:text-brutal-red hover:prose-a:underline-offset-4
                                prose-img:rounded-2xl prose-img:border-2 prose-img:border-brutal-dark prose-img:shadow-[8px_8px_0px_0px_#161513]
                                marker:text-brutal-yellow"
                         v-html="project.content">
                    </div>
                </div>

            </div>
        </div>
    </article>
</template>
