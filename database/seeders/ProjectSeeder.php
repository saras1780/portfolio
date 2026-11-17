<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\Tag;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vue = Tag::create(['name' => 'Vue.js', 'slug' => 'vue-js']);
        $laravel = Tag::create(['name' => 'Laravel', 'slug' => 'laravel']);
        $javascript = Tag::create(['name' => 'JavaScript', 'slug' => 'javascript']);

        // Projet 1
        $quiz = Project::create([
            'title' => 'Quiz des capitales',
            'slug' => 'quiz-des-capitales',
            'summary' => 'Un quiz de géographie en Vue.js...',
            'content' => '<p>Projet du cours d\'interfaces...</p>',
            'cover_path' => 'images/img1.jpeg',
            'demo_url' => 'https://example.com/quiz',
            'repo_url' => 'https://github.com/exemple/quiz-capitales',
            'published_at' => now(),
            'position' => 1,
        ]);
        $quiz->tags()->attach([$vue->id, $javascript->id]);

        // Projet 2 : Météo Wavre
        $meteo = Project::create([
            'title' => 'Météo Wavre',
            'slug' => 'meteo-wavre',
            'summary' => 'Une application de prévisions météorologiques en temps réel pour la ville de Wavre.',
            'content' => '<p>Ce projet permet de consulter la météo locale en exploitant une API externe. L\'interface réactive a été construite pour afficher les données dynamiquement.</p>',
            'cover_path' => 'images/img3.jpg', // Assurez-vous d'avoir ce fichier dans storage/app/public/images/
            'demo_url' => 'https://example.com/meteo-wavre',
            'repo_url' => 'https://github.com/exemple/meteo-wavre',
            'published_at' => now(),
            'position' => 1,
        ]);
        // On l'attache à l'étiquette JavaScript créée au début de votre seeder
        $meteo->tags()->attach([$javascript->id]);


        // Projet 3 : Carnet de recettes
        $recettes = Project::create([
            'title' => 'Carnet de recettes',
            'slug' => 'carnet-de-recettes',
            'summary' => 'Une plateforme back-end pour gérer et sauvegarder ses recettes de cuisine favorites.',
            'content' => '<p>Application développée avec Laravel comprenant un système complet d\'ajout, de modification et de sauvegarde de recettes en base de données.</p>',
            'cover_path' => 'images/img7.jpeg', // Assurez-vous d'avoir ce fichier dans storage/app/public/images/
            'demo_url' => null, // L'exercice demande explicitement de le laisser null
            'repo_url' => 'https://github.com/exemple/carnet-recettes',
            'published_at' => now(),
            'position' => 3,
        ]);
        // On l'attache à l'étiquette Laravel créée au début de votre seeder
        $recettes->tags()->attach([$laravel->id]);
    }
}
