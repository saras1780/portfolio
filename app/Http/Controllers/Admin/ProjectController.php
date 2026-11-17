<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/projects/Index', [
            'projects' => Project::orderBy('position')->get(),
        ]);
    }

    // 1. AFFICHE LE FORMULAIRE
    public function create(): Response
    {
        return Inertia::render('admin/projects/Create', [
            'tags' => Tag::orderBy('name')->get(['id', 'name']),
        ]);
    }

    // 2. REÇOIT ET ENREGISTRE LE FORMULAIRE
    public function store(ProjectRequest $request): RedirectResponse
    {
        // On exclut les tags et le fichier cover des données de base
        $data = $request->safe()->except(['tags', 'cover']);

        // Si une image est téléchargée, on la stocke et on récupère son chemin
        if ($request->hasFile('cover')) {
            $data['cover_path'] = $request->file('cover')->store('projects', 'public');
        }

        $project = Project::create([
            ...$data,
            'position' => Project::max('position') + 1, // Place le projet à la fin
        ]);

        // Enregistre les tags cochés dans la table de liaison (project_tag)
        $project->tags()->sync($request->validated('tags', []));

        // Message de succès qui s'affichera sur la page suivante
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Projet créé avec succès.']);

        return to_route('admin.projects.index');
    }

    public function edit(Project $project): Response
    {
        // On charge les numéros (ids) des tags actuellement associés au projet
        $project->load('tags:id');

        return Inertia::render('admin/projects/Edit', [
            'project' => [
                'id' => $project->id,
                'title' => $project->title,
                'summary' => $project->summary,
                'content' => $project->content,
                'demo_url' => $project->demo_url,
                'repo_url' => $project->repo_url,
                'cover_url' => $project->cover_url, // L'URL de l'image calculée par l'accesseur
                'tags' => $project->tags->pluck('id'),
            ],
            // On envoie la liste complète des tags possibles
            'tags' => Tag::orderBy('name')->get(['id', 'name']),
        ]);
    }

    // 2. ENREGISTRER LA MODIFICATION
    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        $data = $request->safe()->except(['tags', 'cover']);

        // Remplacement de l'image de couverture
        if ($request->hasFile('cover')) {
            // On supprime l'ancienne image UNIQUEMENT si elle a été uploadée (dossier 'projects/')
            if ($project->cover_path && str_starts_with($project->cover_path, 'projects/')) {
                Storage::disk('public')->delete($project->cover_path);
            }

            // On stocke la nouvelle image
            $data['cover_path'] = $request->file('cover')->store('projects', 'public');
        }

        // La FormRequest a interdit le slug (prohibited), donc il ne changera pas
        $project->update($data);

        // On synchronise les nouvelles cases cochées (ajoute les nouvelles, retire les décochées)
        $project->tags()->sync($request->validated('tags', []));

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Projet modifié.']);

        return to_route('admin.projects.index');
    }

    // 3. SUPPRIMER LE PROJET
    public function destroy(Project $project): RedirectResponse
    {
        // On supprime l'image associée avant de supprimer le projet en base de données
        if ($project->cover_path && str_starts_with($project->cover_path, 'projects/')) {
            Storage::disk('public')->delete($project->cover_path);
        }

        $project->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Projet supprimé.']);

        return to_route('admin.projects.index');
    }

    // --- 1. PUBLIER / DÉPUBLIER ---
    public function togglePublished(Project $project): RedirectResponse
    {
        $project->update([
            'published_at' => $project->published_at ? null : now(),
        ]);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => $project->published_at ? 'Projet publié.' : 'Projet repassé en brouillon.',
        ]);

        return to_route('admin.projects.index');
    }

    // --- 2. MONTER ---
    public function moveUp(Project $project): RedirectResponse
    {
        $previous = Project::where('position', '<', $project->position)
            ->orderByDesc('position')
            ->first();

        if ($previous) {
            $this->swapPositions($project, $previous);
        }

        return to_route('admin.projects.index');
    }

    // --- 3. DESCENDRE ---
    public function moveDown(Project $project): RedirectResponse
    {
        $next = Project::where('position', '>', $project->position)
            ->orderBy('position')
            ->first();

        if ($next) {
            $this->swapPositions($project, $next);
        }

        return to_route('admin.projects.index');
    }

    // Fonction outil pour échanger les positions
    private function swapPositions(Project $first, Project $second): void
    {
        [$first->position, $second->position] = [$second->position, $first->position];
        $first->save();
        $second->save();
    }
}
