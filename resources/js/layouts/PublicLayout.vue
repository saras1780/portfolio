<script setup>
import { ref, onMounted } from 'vue';
import { Link } from '@inertiajs/vue3';
import { Toaster } from '@/components/ui/sonner'; // Ajout du Toaster pour les notifications
import { home, about, legal } from '@/routes';
//import { index as projectsIndex } from '@/routes/projects';

const isDark = ref(false);

onMounted(() => {
    isDark.value = document.documentElement.classList.contains('dark');
});

const toggleTheme = () => {
    isDark.value = !isDark.value;
    if (isDark.value) {
        document.documentElement.classList.add('dark');
        localStorage.setItem('appearance', 'dark');
    } else {
        document.documentElement.classList.remove('dark');
        localStorage.setItem('appearance', 'light');
    }
};
</script>

<template>
    <div class="min-h-screen flex flex-col bg-brutal-light dark:bg-brutal-dark text-brutal-dark dark:text-brutal-light transition-colors duration-300 font-roboto font-light">

        <!-- Header mobile-first (empilé sur mobile, en ligne sur bureau) -->
        <header class="sticky top-0 z-50 bg-brutal-light dark:bg-brutal-dark border-b-2 border-brutal-dark dark:border-brutal-light transition-colors duration-300">

            <div class="flex flex-col sm:flex-row items-center justify-between py-4 px-6 md:px-12 lg:px-24 gap-4">

                <!-- Logo avec la police Vina Sans -->
                <Link :href="home()" class="text-4xl md:text-5xl font-vina tracking-wide text-brutal-red dark:text-brutal-yellow hover:opacity-80 transition-opacity">
                    Sara Sambree
                </Link>

                <div class="flex items-center gap-6 md:gap-8">
                    <!-- Navigation multi-pages -->
                    <nav class="flex justify-center sm:justify-end gap-5 md:gap-8 font-bold uppercase tracking-wider text-xs md:text-sm">
                        <!-- On utilise <a> au lieu de <Link> et on pointe vers l'ID des sections -->
                        <a href="/#projets" class="hover:text-brutal-teal transition-colors">Projets</a>
                        <a href="/#a-propos" class="hover:text-brutal-red transition-colors">À propos</a>
                        <a href="/#contact" class="hover:text-brutal-yellow transition-colors">Contact</a>
                    </nav>

                    <!-- Bouton Thème Brutaliste -->
                    <button @click="toggleTheme" class="p-2 border-2 border-brutal-dark dark:border-brutal-light rounded-full bg-brutal-yellow text-brutal-dark hover:bg-brutal-teal transition-colors shadow-[2px_2px_0px_0px_#161513] dark:shadow-[2px_2px_0px_0px_#FBFCFF]" aria-label="Basculer le thème">
                        <svg v-if="!isDark" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 md:w-5 md:h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                        </svg>
                        <svg v-else xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 md:w-5 md:h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                        </svg>
                    </button>
                </div>
            </div>
        </header>

        <main class="flex-1">
            <slot />
        </main>

        <footer class="py-8 flex flex-col items-center justify-center text-sm font-bold uppercase tracking-widest border-t-2 border-brutal-dark dark:border-brutal-light bg-brutal-dark text-brutal-light dark:bg-brutal-light dark:text-brutal-dark transition-colors duration-300">
            <span>© Sara Sambrée 2026</span>
            <hr class="w-12 border-t-2 border-brutal-light dark:border-brutal-dark my-4 opacity-50">
            <Link :href="legal()" class="hover:text-brutal-yellow transition-colors underline underline-offset-4">Mentions légales</Link>
        </footer>

        <Toaster />
    </div>
</template>
