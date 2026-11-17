<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    public function index(): Response
    {
        $projects = Project::published()
            ->with('tags')
            ->orderBy('position')
            ->get()
            ->map(fn(Project $project) => [
                // 1. On retire les accents ici, projet par projet, pendant qu'on crée la liste !
                'title' => Str::ascii($project->title),
                'slug' => $project->slug,
                'summary' => $project->summary,
                'cover_url' => $project->cover_url,
                'tags' => $project->tags->pluck('name'),
            ]);

        return Inertia::render('Home', [
            'projects' => $projects,
        ]);
    }

    public function show(Project $project): Response
    {
        abort_if($project->published_at === null, 404);

        $project->load('tags');

        $displayTitle = Str::ascii($project->title);
        $project->title = $displayTitle;

        return Inertia::render('projects/Show', [
            'project' => [
                ...$project->only('title', 'slug', 'summary', 'content', 'demo_url', 'repo_url', 'cover_url'),
                'tags' => $project->tags->pluck('name'),
            ],
        ])->withViewData([
            'meta' => [
                'title' => $displayTitle,
                'description' => $project->summary,
                'image' => $project->cover_url,
            ],
        ]);
    }
}
