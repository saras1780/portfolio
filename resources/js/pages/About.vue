<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { home } from '@/routes';
</script>

<template>
    <Head title="À propos & Compétences" />

    <!-- CONTENEUR PRINCIPAL AVEC FOND QUADRILLÉ -->
    <div class="pt-12 md:pt-24 font-roboto font-light overflow-x-hidden text-brutal-dark dark:text-brutal-light bg-[image:radial-gradient(#161513_1px,transparent_1px)] dark:bg-[image:radial-gradient(#FBFCFF_1px,transparent_1px)] [background-size:32px_32px] min-h-screen">

        <!-- HEADER A PROPOS -->
        <section class="grid md:grid-cols-12 gap-12 mb-24 px-6 md:px-12 lg:px-24 items-center relative z-10">

            <div class="col-span-12 md:col-span-7 relative">

                <!-- Sticker Étoile -->
                <svg class="absolute -top-12 -left-8 w-20 h-20 text-brutal-yellow drop-shadow-[4px_4px_0px_#161513] animate-[spin_10s_linear_infinite] z-[-1]" viewBox="0 0 100 100" fill="currentColor" stroke="#161513" stroke-width="4">
                    <path d="M50 5 L60 40 L95 50 L60 60 L50 95 L40 60 L5 50 L40 40 Z" />
                </svg>

                <!-- Bouton retour -->
                <Link :href="home()" class="inline-flex items-center mb-16 bg-brutal-light dark:bg-brutal-dark text-brutal-dark dark:text-brutal-light px-6 py-3 font-bold uppercase tracking-wider text-sm border-2 border-brutal-dark dark:border-brutal-light rounded-xl shadow-[4px_4px_0px_0px_#161513] dark:shadow-[4px_4px_0px_0px_#FBFCFF] hover:bg-brutal-red hover:text-brutal-light dark:hover:bg-brutal-red dark:hover:text-brutal-light transition-colors">
                    ← Retour
                </Link>

                <h1 class="text-7xl md:text-8xl lg:text-9xl font-vina uppercase tracking-wide leading-tight mb-8 text-brutal-red dark:text-brutal-yellow space-y-4">
                    <span class="inline-block bg-brutal-light dark:bg-brutal-dark px-3 py-2 rounded-xl">HELLO,</span><br/>
                    <span class="inline-block bg-brutal-light dark:bg-brutal-dark px-3 py-2 rounded-xl">C'EST SARA !</span>
                </h1>

                <!-- Textes de présentation dans une boîte stylisée -->
                <div class="bg-brutal-light dark:bg-brutal-dark border-2 border-brutal-dark dark:border-brutal-light p-6 rounded-2xl shadow-[6px_6px_0px_0px_#161513] dark:shadow-[6px_6px_0px_0px_#429EA6] max-w-xl">
                    <p class="text-xl font-bold opacity-90 mb-4 leading-relaxed">
                        Diplômée en webdesign, j'ai développé un œil attentif pour l'esthétique, l'ergonomie et la création d'interfaces utilisateur engageantes.
                    </p>
                    <p class="text-lg font-light opacity-80 leading-relaxed">
                        Aujourd'hui, je poursuis mon évolution en tant qu'étudiante en développement web à l'IFOSUP Wavre. Mon objectif a toujours été de transformer des idées complexes en expériences numériques simples, fluides et esthétiques.
                    </p>
                </div>
            </div>

            <!-- Bloc Photo / Contact (Façon Polaroïd + Post-it) -->
            <div class="col-span-12 md:col-span-5 relative mt-12 md:mt-0">

                <!-- Espace Photo style Polaroïd Brutaliste -->
                <div class="w-full h-80 bg-brutal-light border-2 border-brutal-dark p-3 pb-12 rounded-2xl shadow-[8px_8px_0px_0px_#161513] rotate-[3deg] relative z-10">
                    <!-- Scotch en haut -->
                    <div class="absolute -top-4 left-1/2 -translate-x-1/2 w-20 h-8 bg-white/50 border-2 border-brutal-dark rotate-[-4deg] backdrop-blur-sm shadow-sm z-20"></div>

                    <div class="w-full h-full border-2 border-brutal-dark overflow-hidden rounded-xl bg-brutal-teal flex items-center justify-center">
                        <img src="../../../storage/app/public/images/bele.png" alt="Photo de Sara Sambrée" class="w-full h-auto max-h-full object-contain scale-150 object-top grayscale hover:grayscale-0 transition-all duration-500" />
                    </div>
                </div>

                <!-- Bloc contact : Post-it jaune -->
                <div class="bg-brutal-yellow text-brutal-dark border-2 border-brutal-dark rounded-2xl p-8 -mt-16 relative z-20 mx-6 shadow-[8px_8px_0px_0px_#161513] rotate-[-4deg]">
                    <h3 class="text-4xl font-vina tracking-wide uppercase mb-6 text-brutal-red">Contact</h3>
                    <ul class="space-y-4 font-bold text-sm tracking-wide">
                        <li class="flex items-center gap-2">
                            <span class="text-xl"></span> Wavre, Belgique
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="text-xl"></span> ......@hotmail.com
                        </li>
                        <li class="mt-6 pt-4 border-t-2 border-brutal-dark/20">
                            <!-- Bouton Linkedin -->
                            <a href="https://www.linkedin.com/in/sara-sambr%C3%A9e-6bb190327/" target="_blank" class="inline-block w-full text-center bg-brutal-teal text-brutal-dark font-bold uppercase tracking-wider px-6 py-3 border-2 border-brutal-dark rounded-xl hover:bg-brutal-light transition-colors shadow-[4px_4px_0px_0px_#161513]">
                                Linkedin
                            </a>

                            <br><br>

                            <!-- Bouton Github -->
                            <a href="https://github.com/saras1780" target="_blank" class="inline-block w-full text-center bg-brutal-teal text-brutal-dark font-bold uppercase tracking-wider px-6 py-3 border-2 border-brutal-dark rounded-xl hover:bg-brutal-light transition-colors shadow-[4px_4px_0px_0px_#161513]">
                                Github
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- SECTION CV ÉDITORIAL -->
        <section class="border-y-2 border-brutal-dark dark:border-brutal-light bg-brutal-light dark:bg-brutal-dark relative z-10">
            <div class="grid md:grid-cols-2">

                <!-- COLONNE GAUCHE (Formations & Expériences) -->
                <div class="p-6 md:p-12 lg:p-20 border-b-2 md:border-b-0 md:border-r-2 border-brutal-dark dark:border-brutal-light relative bg-[image:radial-gradient(#161513_1px,transparent_1px)] dark:bg-[image:radial-gradient(#FBFCFF_1px,transparent_1px)] [background-size:32px_32px]">

                    <!-- Fond blanc sous le titre -->
                    <h2 class="inline-block bg-brutal-light dark:bg-brutal-dark text-6xl font-vina tracking-wide uppercase text-brutal-teal mb-10 px-2 rounded-xl">Formations</h2>

                    <div class="relative border-l-4 border-brutal-dark dark:border-brutal-light ml-4 space-y-12 mb-16 bg-brutal-light dark:bg-brutal-dark p-6 rounded-3xl border-2 shadow-[8px_8px_0px_0px_#161513] dark:shadow-[8px_8px_0px_0px_#429EA6]">

                        <div class="relative pl-6">
                            <!-- Puce chrono brutaliste -->
                            <div class="absolute -left-[42px] top-0 w-8 h-8 bg-brutal-yellow border-2 border-brutal-dark rounded-full"></div>
                            <div class="flex flex-col md:flex-row md:items-baseline gap-2 md:gap-4 mb-2">
                                <span class="bg-brutal-dark text-brutal-light dark:bg-brutal-light dark:text-brutal-dark px-3 py-1 rounded-lg font-bold text-xs uppercase tracking-widest">EN COURS</span>
                                <span class="font-vina text-3xl tracking-wide text-brutal-red dark:text-brutal-yellow uppercase mt-2 md:mt-0">IFOSUP Wavre</span>
                            </div>
                            <p class="font-bold opacity-90 text-lg">Développement Web</p>
                        </div>

                        <div class="relative pl-6">
                            <div class="absolute -left-[42px] top-0 w-8 h-8 bg-brutal-teal border-2 border-brutal-dark rounded-full"></div>
                            <div class="flex flex-col md:flex-row md:items-baseline gap-2 md:gap-4 mb-2">
                                <span class="bg-brutal-dark text-brutal-light dark:bg-brutal-light dark:text-brutal-dark px-3 py-1 rounded-lg font-bold text-xs uppercase tracking-widest">DIPLOMEE</span>
                                <span class="font-vina text-3xl tracking-wide text-brutal-red dark:text-brutal-yellow uppercase mt-2 md:mt-0">Webdesign</span>
                            </div>
                            <p class="font-bold opacity-90 text-lg">Création d'interfaces et ergonomie</p>
                        </div>
                    </div>

                    <!-- Expériences (Boîte Brutaliste Jaune) -->
                    <div class="bg-brutal-yellow text-brutal-dark p-8 md:p-10 mt-8 border-2 border-brutal-dark rounded-3xl shadow-[8px_8px_0px_0px_#161513] w-full relative z-10 rotate-[1deg]">
                        <!-- Scotch -->
                        <div class="absolute -top-4 right-10 w-16 h-8 bg-white/40 border-2 border-brutal-dark rotate-[5deg] backdrop-blur-sm shadow-sm"></div>

                        <!-- "EXPERIENCES" sans accent pour Vina Sans -->
                        <h2 class="text-6xl font-vina tracking-wide uppercase mb-10 text-brutal-red">EXPERIENCES</h2>

                        <div class="relative border-l-4 border-brutal-dark ml-4 space-y-8 mb-10 pl-6">
                            <div class="flex flex-col md:flex-row md:items-baseline gap-2 md:gap-4 mb-2">
                                <!-- "RECEMMENT" sans accent pour Vina Sans -->
                                <span class="bg-brutal-dark text-brutal-light px-3 py-1 rounded-lg font-bold text-xs uppercase tracking-widest">RECEMMENT</span>
                                <span class="font-vina text-3xl tracking-wide uppercase mt-2 md:mt-0">Portfolio & Projets</span>
                            </div>
                            <p class="font-bold text-base opacity-90">Design UI/UX et développement front-end/back-end.</p>
                        </div>
                    </div>
                </div>

                <!-- COLONNE DROITE (Compétences) -->
                <div class="p-6 md:p-12 lg:p-20 flex flex-col justify-start bg-brutal-teal dark:bg-brutal-dark">

                    <!-- Typographie Superposée Vina Sans (COMPETENCES sans accents) -->
                    <!-- text-brutal-light remplace text-transparent pour cacher les lignes en dessous ! -->
                    <div class="relative flex flex-col font-vina text-[12vw] sm:text-[10vw] md:text-[8vw] lg:text-[7vw] leading-[0.85] uppercase mb-16 select-none pt-4">
                        <span class="text-brutal-teal dark:text-brutal-dark z-0" style="-webkit-text-stroke: 2px #E0A458;">COMPETENCES</span>
                        <span class="text-brutal-teal dark:text-brutal-dark z-0 -mt-[4vw]" style="-webkit-text-stroke: 2px #E0A458;">COMPETENCES</span>
                        <span class="text-brutal-red relative z-10 -mt-[4vw]">COMPETENCES</span>
                        <span class="text-brutal-teal dark:text-brutal-dark -mt-[4vw] z-0" style="-webkit-text-stroke: 2px #E0A458;">COMPETENCES</span>
                    </div>

                    <div class="grid grid-cols-1 gap-12 bg-brutal-light dark:bg-brutal-dark border-2 border-brutal-dark dark:border-brutal-light p-8 rounded-3xl shadow-[8px_8px_0px_0px_#161513] dark:shadow-[8px_8px_0px_0px_#E0A458]">

                        <!-- Front-end -->
                        <div>
                            <h3 class="font-vina text-4xl uppercase tracking-wide mb-6 text-brutal-red">Front-end</h3>
                            <div class="flex flex-wrap gap-4">
                                <span class="flex items-center bg-brutal-light text-brutal-dark px-4 py-2 border-2 border-brutal-dark rounded-xl font-bold text-sm shadow-[4px_4px_0px_0px_#161513]">
                                    <img src="https://www.svgrepo.com/show/521706/html.svg" alt="" class="w-6 h-6 mr-2" /> HTML/CSS
                                </span>
                                <span class="flex items-center bg-brutal-light text-brutal-dark px-4 py-2 border-2 border-brutal-dark rounded-xl font-bold text-sm shadow-[4px_4px_0px_0px_#161513]">
                                    <img src="https://www.svgrepo.com/show/508920/js01.svg" alt="" class="w-6 h-6 mr-2" /> JavaScript
                                </span>
                                <span class="flex items-center bg-brutal-light text-brutal-dark px-4 py-2 border-2 border-brutal-dark rounded-xl font-bold text-sm shadow-[4px_4px_0px_0px_#161513]">
                                    <img src="https://www.svgrepo.com/show/342350/vue-js.svg" alt="" class="w-6 h-6 mr-2" /> Vue.js
                                </span>
                                <span class="flex items-center bg-brutal-light text-brutal-dark px-4 py-2 border-2 border-brutal-dark rounded-xl font-bold text-sm shadow-[4px_4px_0px_0px_#161513]">
                                    <img src="https://www.svgrepo.com/show/306831/tailwindcss.svg" alt="" class="w-6 h-6 mr-2" /> Tailwind
                                </span>
                                <span class="flex items-center bg-brutal-light text-brutal-dark px-4 py-2 border-2 border-brutal-dark rounded-xl font-bold text-sm shadow-[4px_4px_0px_0px_#161513]">
                                    <img src="https://www.svgrepo.com/show/342077/nuxt-js.svg" alt="" class="w-6 h-6 mr-2" /> Nuxt
                                </span>
                            </div>
                        </div>

                        <!-- Back-end -->
                        <div>
                            <h3 class="font-vina text-4xl uppercase tracking-wide mb-6 text-brutal-yellow">Back-end</h3>
                            <div class="flex flex-wrap gap-4">
                                <span class="flex items-center bg-brutal-light text-brutal-dark px-4 py-2 border-2 border-brutal-dark rounded-xl font-bold text-sm shadow-[4px_4px_0px_0px_#161513]">
                                    <img src="https://www.svgrepo.com/show/508936/php02.svg" alt="" class="w-6 h-6 mr-2" /> PHP
                                </span>
                                <span class="flex items-center bg-brutal-light text-brutal-dark px-4 py-2 border-2 border-brutal-dark rounded-xl font-bold text-sm shadow-[4px_4px_0px_0px_#161513]">
                                    <img src="https://www.svgrepo.com/show/473693/laravel.svg" alt="" class="w-6 h-6 mr-2" /> Laravel
                                </span>
                                <span class="flex items-center bg-brutal-light text-brutal-dark px-4 py-2 border-2 border-brutal-dark rounded-xl font-bold text-sm shadow-[4px_4px_0px_0px_#161513]">
                                    <img src="https://www.svgrepo.com/show/341068/sql.svg" alt="" class="w-6 h-6 mr-2" /> MySQL
                                </span>
                                <span class="flex items-center bg-brutal-light text-brutal-dark px-4 py-2 border-2 border-brutal-dark rounded-xl font-bold text-sm shadow-[4px_4px_0px_0px_#161513]">
                                    <svg class="w-6 h-6 mr-2 text-brutal-dark" viewBox="0 0 24 24" fill="currentColor"><path d="M8.7 11.2h6.6L12 17.5l-3.3-6.3zM15.4 6.5l3.3 6.3h-6.6L15.4 6.5zM8.6 6.5l3.3 6.3H5.3L8.6 6.5z"/></svg> Inertia
                                </span>
                                <span class="flex items-center bg-brutal-light text-brutal-dark px-4 py-2 border-2 border-brutal-dark rounded-xl font-bold text-sm shadow-[4px_4px_0px_0px_#161513]">
                                    <img src="https://www.svgrepo.com/show/501796/wordpress.svg" alt="" class="w-6 h-6 mr-2" /> WordPress
                                </span>
                            </div>
                        </div>

                        <!-- Outils & Design -->
                        <div>
                            <h3 class="font-vina text-4xl uppercase tracking-wide mb-6 text-brutal-teal">Outils & Design</h3>
                            <div class="flex flex-wrap gap-4">
                                <span class="flex items-center bg-brutal-light text-brutal-dark px-4 py-2 border-2 border-brutal-dark rounded-xl font-bold text-sm shadow-[4px_4px_0px_0px_#161513]">
                                    <img src="https://www.svgrepo.com/show/508749/illustrator.svg" alt="" class="w-6 h-6 mr-2" /> Illustrator
                                </span>
                                <span class="flex items-center bg-brutal-light text-brutal-dark px-4 py-2 border-2 border-brutal-dark rounded-xl font-bold text-sm shadow-[4px_4px_0px_0px_#161513]">
                                    <img src="https://www.svgrepo.com/show/508752/photoshop.svg" alt="" class="w-6 h-6 mr-2" /> Photoshop
                                </span>
                                <span class="flex items-center bg-brutal-light text-brutal-dark px-4 py-2 border-2 border-brutal-dark rounded-xl font-bold text-sm shadow-[4px_4px_0px_0px_#161513]">
                                    <img src="https://www.svgrepo.com/show/521688/github.svg" alt="" class="w-6 h-6 mr-2" /> GitHub
                                </span>
                                <span class="flex items-center bg-brutal-light text-brutal-dark px-4 py-2 border-2 border-brutal-dark rounded-xl font-bold text-sm shadow-[4px_4px_0px_0px_#161513]">
                                    <img src="https://www.svgrepo.com/show/378478/vscode-fill.svg" alt="" class="w-6 h-6 mr-2" /> VS Code
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION INFÉRIEURE : Langues & Centres d'intérêt -->
<section class="border-b-2 border-brutal-dark dark:border-brutal-light relative z-10">
    <!-- On passe à une grille de 12 colonnes. Langues prend 4, Intérêts prend 8 -->
    <div class="grid lg:grid-cols-12">

        <!-- Langues (4 colonnes sur 12) -->
        <div class="lg:col-span-4 p-6 md:p-10 lg:p-12 border-b-2 lg:border-b-0 lg:border-r-2 border-brutal-dark dark:border-brutal-light bg-brutal-yellow text-brutal-dark flex flex-col justify-center">
            <h2 class="text-5xl font-vina tracking-wide uppercase mb-8 text-brutal-red text-center lg:text-left">LANGUES</h2>

            <div class="flex flex-col gap-6 max-w-xs mx-auto lg:mx-0 bg-brutal-light p-6 rounded-2xl border-2 border-brutal-dark shadow-[4px_4px_0px_0px_#161513] rotate-[-1deg]">
                <div>
                    <h4 class="font-vina text-2xl uppercase tracking-wide mb-1 text-brutal-teal">FRANCAIS</h4>
                    <p class="font-bold uppercase tracking-widest text-xs">Natif</p>
                </div>
                <div>
                    <h4 class="font-vina text-2xl uppercase tracking-wide mb-1 text-brutal-teal">ANGLAIS</h4>
                    <p class="font-bold uppercase tracking-widest text-xs">Intermédiaire</p>
                </div>
            </div>
        </div>

        <!-- Hobbies (8 colonnes sur 12 : beaucoup plus de place pour les carrés !) -->
        <div class="lg:col-span-8 p-6 md:p-10 lg:p-12 bg-brutal-light dark:bg-brutal-dark">
            <h2 class="text-5xl font-vina tracking-wide uppercase mb-10 text-brutal-yellow text-center lg:text-left">INTERETS</h2>

            <!-- Les carrés sont un peu rétrécis (w-24 h-24) pour garantir qu'ils tiennent sur 2 lignes -->
            <div class="flex flex-wrap justify-center lg:justify-start gap-4">

                <!-- Design -->
                <div class="flex flex-col items-center justify-center w-24 h-24 group bg-brutal-teal text-brutal-dark rounded-2xl border-2 border-brutal-dark shadow-[4px_4px_0px_0px_#161513] hover:translate-y-1 hover:shadow-[2px_2px_0px_0px_#161513] transition-all rotate-[-2deg] cursor-default">
                    <svg class="w-10 h-10 mb-2 group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                    <span class="text-sm font-bold uppercase tracking-widest font-vina">Design</span>
                </div>

                <!-- Voyages -->
                <div class="flex flex-col items-center justify-center w-24 h-24 group bg-brutal-red text-brutal-light rounded-2xl border-2 border-brutal-dark shadow-[4px_4px_0px_0px_#161513] hover:translate-y-1 hover:shadow-[2px_2px_0px_0px_#161513] transition-all rotate-[3deg] cursor-default">
                    <svg class="w-10 h-10 mb-2 group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24"><path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/></svg>
                    <span class="text-sm font-bold uppercase tracking-widest font-vina">Voyages</span>
                </div>

                <!-- Art -->
                <div class="flex flex-col items-center justify-center w-24 h-24 group bg-brutal-yellow text-brutal-dark rounded-2xl border-2 border-brutal-dark shadow-[4px_4px_0px_0px_#161513] hover:translate-y-1 hover:shadow-[2px_2px_0px_0px_#161513] transition-all rotate-[-1deg] cursor-default">
                    <svg class="w-10 h-10 mb-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.53 16.122a3 3 0 00-5.78 1.128 2.25 2.25 0 01-2.4 2.245 4.5 4.5 0 008.4-2.245c0-.399-.078-.78-.22-1.128zm0 0a15.998 15.998 0 003.388-1.62m-5.043-.025a15.994 15.994 0 011.622-3.395m3.42 3.42a15.995 15.995 0 004.764-4.648l3.879-6.84a1.5 1.5 0 00-1.4-2.127h-.714a1.5 1.5 0 00-1.12.508L12.03 10.61a15.995 15.995 0 00-3.155 4.766m3.155-4.766a15.995 15.995 0 00-4.766 3.155" /></svg>
                    <span class="text-sm font-bold uppercase tracking-widest font-vina">Art</span>
                </div>

                <!-- Photographie -->
                <div class="flex flex-col items-center justify-center w-24 h-24 group bg-brutal-light text-brutal-dark rounded-2xl border-2 border-brutal-dark shadow-[4px_4px_0px_0px_#161513] hover:translate-y-1 hover:shadow-[2px_2px_0px_0px_#161513] transition-all rotate-[2deg] cursor-default">
                    <svg class="w-10 h-10 mb-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z" /><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z" /></svg>
                    <span class="text-sm font-bold uppercase tracking-widest font-vina">Photo</span>
                </div>

                <!-- Valorant (avec le V du logo officiel) -->
                <div class="flex flex-col items-center justify-center w-24 h-24 group bg-brutal-dark text-brutal-light rounded-2xl border-2 border-brutal-dark shadow-[4px_4px_0px_0px_#161513] dark:border-brutal-light dark:shadow-[4px_4px_0px_0px_#429EA6] hover:translate-y-1 hover:shadow-[2px_2px_0px_0px_#161513] transition-all rotate-[-3deg] cursor-default">
                    <svg class="w-10 h-10 mb-2 group-hover:scale-110 transition-transform text-brutal-red" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M16.142 4.1L24 16.74L16.273 20L16.142 4.1ZM2.1 4.1L12.569 20L5.309 17.5L2.1 4.1Z" />
                    </svg>
                    <span class="text-sm font-bold uppercase tracking-widest font-vina mt-1">Valorant</span>
                </div>

                <!-- Danse -->
                <div class="flex flex-col items-center justify-center w-24 h-24 group bg-brutal-teal text-brutal-dark rounded-2xl border-2 border-brutal-dark shadow-[4px_4px_0px_0px_#161513] hover:translate-y-1 hover:shadow-[2px_2px_0px_0px_#161513] transition-all rotate-[4deg] cursor-default">
                    <svg class="w-10 h-10 mb-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 9l10.5-3m0 6.553v3.75a2.25 2.25 0 01-1.632 2.163l-1.32.377a1.803 1.803 0 11-.99-3.467l2.31-.66a2.25 2.25 0 001.632-2.163zm0 0V2.25L9 5.25v10.303m0 0v3.75a2.25 2.25 0 01-1.632 2.163l-1.32.377a1.803 1.803 0 01-.99-3.467l2.31-.66A2.25 2.25 0 009 15.553z" /></svg>
                    <span class="text-sm font-bold uppercase tracking-widest font-vina">Danse</span>
                </div>

                <!-- Kirby -->
                <div class="flex flex-col items-center justify-center w-24 h-24 group bg-brutal-red text-brutal-light rounded-2xl border-2 border-brutal-dark shadow-[4px_4px_0px_0px_#161513] hover:translate-y-1 hover:shadow-[2px_2px_0px_0px_#161513] transition-all rotate-[-2deg] cursor-default">
                    <svg class="w-10 h-10 mb-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" /></svg>
                    <span class="text-sm font-bold uppercase tracking-widest font-vina">Kirby</span>
                </div>

            </div>
        </div>
    </div>
</section>

    </div>
</template>
