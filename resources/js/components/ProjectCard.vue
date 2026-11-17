<script setup>
import { Link } from '@inertiajs/vue3';
import { Badge } from '@/components/ui/badge';
import { show } from '@/routes/projects';

defineProps({
    project: Object,
});
</script>

<template>
    <article class="group bg-brutal-light dark:bg-brutal-dark border-2 border-brutal-dark dark:border-brutal-light rounded-2xl p-6 shadow-[8px_8px_0px_0px_#161513] dark:shadow-[8px_8px_0px_0px_#429EA6] hover:shadow-[12px_12px_0px_0px_#AA5042] transition-all duration-300 transform hover:-translate-y-1 flex flex-col font-roboto">

        <div class="border-2 border-brutal-dark dark:border-brutal-light rounded-xl overflow-hidden mb-6 bg-brutal-light/5">
            <img
                v-if="project.cover_url"
                :src="project.cover_url"
                alt=""
                width="1200"
                height="675"
                loading="lazy"
                class="aspect-video w-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500"
            />
        </div>

        <div class="flex-grow flex flex-col">
            <h3 class="font-vina text-4xl tracking-wide mb-3 uppercase text-brutal-dark dark:text-brutal-light">
                <Link :href="show(project)" class="hover:text-brutal-teal transition-colors">
                    {{ project.title }}
                </Link>
            </h3>

            <p class="text-sm font-light opacity-80 line-clamp-2 mb-4 text-brutal-dark dark:text-brutal-light">
                {{ project.summary }}
            </p>

            <ul v-if="project.tags" class="flex flex-wrap gap-2 mt-auto pt-4">
                <li v-for="tag in project.tags" :key="tag">
                    <Badge class="bg-brutal-dark text-brutal-light rounded-lg font-bold text-xs shadow-[2px_2px_0px_0px_#E0A458]">{{ tag }}</Badge>
                </li>
            </ul>
        </div>
    </article>
</template>
