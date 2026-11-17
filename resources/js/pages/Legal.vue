<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { home } from '@/routes';
</script>

<template>
    <Head title="Mentions légales">
        <meta head-key="description" name="description" content="Éditeur, hébergeur et données personnelles du portfolio de Sara Sambrée." />
    </Head>

    <div class="min-h-screen py-16 px-6 font-roboto bg-[image:radial-gradient(#161513_1px,transparent_1px)] dark:bg-[image:radial-gradient(#FBFCFF_1px,transparent_1px)] [background-size:32px_32px]">

        <div class="max-w-4xl mx-auto">

            <!-- Bouton Retour -->
            <div class="mb-12">
                <Link :href="home()" class="inline-flex items-center gap-2 bg-brutal-light dark:bg-brutal-dark text-brutal-dark dark:text-brutal-light px-6 py-3 font-bold uppercase tracking-wider text-sm border-2 border-brutal-dark dark:border-brutal-light rounded-xl shadow-[4px_4px_0px_0px_#161513] dark:shadow-[4px_4px_0px_0px_#FBFCFF] hover:bg-brutal-yellow hover:text-brutal-dark dark:hover:bg-brutal-yellow transition-colors">
                    ← Retour à l'accueil
                </Link>
            </div>

            <div class="flex items-center gap-4 mb-12">
                <div class="bg-brutal-light dark:bg-brutal-dark p-4 rounded-2xl flex items-center gap-4 border-2 border-transparent">
                    <svg class="w-10 h-10 text-brutal-teal drop-shadow-[2px_2px_0px_#161513]" fill="currentColor" viewBox="0 0 24 24" stroke="#161513" stroke-width="1.5"><path d="M12 0L14.5 9.5L24 12L14.5 14.5L12 24L9.5 14.5L0 12L9.5 9.5L12 0Z"/></svg>
                    <h1 class="text-6xl md:text-7xl font-vina tracking-wide uppercase mt-2 text-brutal-dark dark:text-brutal-light">Mentions legales</h1>
                </div>
            </div>

            <!-- Contenu dans une boîte Post-it blanche -->
            <div class="bg-brutal-light text-brutal-dark border-2 border-brutal-dark p-8 md:p-12 rounded-3xl shadow-[8px_8px_0px_0px_#161513] relative z-10">

                <div class="prose max-w-none prose-headings:font-vina prose-headings:uppercase prose-headings:tracking-wide prose-h2:text-4xl prose-h2:text-brutal-red prose-h2:mt-12 prose-h2:mb-4 prose-p:font-light prose-p:text-lg">

                    <h2>Editeur du site</h2>
                    <p>
                        <strong>Sara Sambrée</strong>, étudiante en développement web à l'IFOSUP Wavre.<br>
                        Contact : Via le formulaire de la page d'accueil.
                    </p>

                    <h2>Hebergeur</h2>
                    <p>OVH SAS, 2 rue Kellermann, 59100 Roubaix, France.</p>

                    <h2>Donnees personnelles</h2>
                    <p>
                        Le formulaire de contact enregistre votre nom, votre adresse e-mail et votre message, dans le seul but de vous répondre. Ces informations ne sont ni vendues, ni transmises à des tiers. Vous pouvez me contacter via le formulaire pour en demander l'effacement.
                    </p>

                    <h2>Cookies</h2>
                    <p>
                        Ce site ne dépose aucun cookie de mesure d'audience ni de publicité. Il utilise exclusivement les cookies techniques strictement nécessaires à son fonctionnement (session et protection des formulaires).
                    </p>
                </div>

            </div>
        </div>
    </div>
</template>
