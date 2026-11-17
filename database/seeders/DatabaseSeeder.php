<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Sara Sambrée', // Votre nom complet
            'email' => 'admin@example.com', // L'adresse email pour la connexion
        ]);

        // Appel du seeder de vos projets (assurez-vous d'avoir ce seeder prêt)
        $this->call(ProjectSeeder::class);
    }
}
