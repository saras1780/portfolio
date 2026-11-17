<?php

use App\Models\Project;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

// 1. Vérifier que la page des projets liste bien les projets publiés
test('the projects page lists the published projects', function () {
    // Crée 2 projets (la fabrique les publie par défaut avec un published_at valide)
    Project::factory()->count(2)->create();

    // On visite la page d'accueil '/' au lieu de '/projets'
    $this->get('/')
        ->assertOk()
        ->assertInertia(
            fn(Assert $page) => $page
                // Le composant rendu est 'Home' et non 'projects/Index'
                ->component('Home')
                ->has('projects', 2)
        );
});

// 2. Vérifier que la fiche d'un projet affiche bien les bonnes données Inertia (sans problème d'accents)
test('a project page shows its title', function () {
    Project::factory()->create([
        'title' => 'Météo Wavre',
        'slug' => 'meteo-wavre'
    ]);

    $this->get('/projets/meteo-wavre')
        ->assertOk()
        ->assertInertia(
            fn(Assert $page) => $page
                ->component('projects/Show')
                ->where('project.title', 'Météo Wavre')
        );
});

// 3. Vérifier la protection du back-office contre les visiteurs non connectés
test('guests cannot open the admin', function () {
    $this->get('/admin/projets')
        ->assertRedirect('/login');
});

// 4. Vérifier qu'un administrateur connecté peut créer un projet valide
test('the author can create a project', function () {
    // actingAs() connecte un faux utilisateur pour ce test
    $this->actingAs(User::factory()->create())
        ->post('/admin/projets', [
            'title' => 'Mon portfolio',
            'summary' => 'Le site que vous lisez.',
        ])
        ->assertRedirect('/admin/projets')
        // ATTENTION : Ce message doit correspondre EXACTEMENT au texte de votre ProjectController
        ->assertInertiaFlash('toast.message', 'Projet créé avec succès.');

    // Vérifie que le slug a bien été généré et enregistré en base de données
    expect(Project::where('slug', 'mon-portfolio')->exists())->toBeTrue();
});

// 5. Vérifier que la validation bloque un formulaire sans titre
test('a project without title is refused', function () {
    $this->actingAs(User::factory()->create())
        ->post('/admin/projets', [
            'title' => '',
            'summary' => 'Un résumé.'
        ])
        ->assertSessionHasErrors('title');

    // Vérifie que rien n'a été inséré dans la base de données
    expect(Project::count())->toBe(0);
});

// 6. BONUS : Vérifier qu'un brouillon n'est pas accessible au public
test('a draft project returns 404', function () {
    // On force 'published_at' à null pour simuler un brouillon (ou utiliser la méthode draft() de la factory si définie)
    Project::factory()->create([
        'slug' => 'pas-fini',
        'published_at' => null,
    ]);

    // Un visiteur qui tente d'accéder au brouillon doit se heurter à une erreur 404 (Not Found)
    $this->get('/projets/pas-fini')
        ->assertNotFound();
});

test('a project page has Open Graph tags in the HTML', function () {
    $project = \App\Models\Project::factory()->create([
        'title' => 'Météo Wavre',
        'slug' => 'meteo-wavre',
        'summary' => 'La météo heure par heure.',
        'cover_path' => 'images/meteo-wavre.jpg',
        'published_at' => now(), // Important pour que le projet soit visible !
    ]);

    $this->get('/projets/meteo-wavre')
        ->assertSee('<meta property="og:title" content="METEO WAVRE">', false) // Notez le "METEO" sans accent (Str::ascii)
        ->assertSee('<meta property="og:description" content="La météo heure par heure.">', false)
        ->assertSee('/storage/images/meteo-wavre.jpg', false);
});

test('the legal notice page exists', function () {
    $this->get('/mentions-legales')
        ->assertOk()
        ->assertInertia(fn(\Inertia\Testing\AssertableInertia $page) => $page->component('Legal'));
});
