<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Support\Str; // <-- Import indispensable pour gérer le texte
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(): Response
    {
        $projects = Project::published()
            ->orderBy('position')
            ->get()
            ->map(fn(Project $project) => [
                'title' => Str::ascii($project->title),
                'slug' => $project->slug,
                'summary' => $project->summary,
                'cover_url' => $project->cover_url,
                'tags' => $project->tags->pluck('name'),
            ]);

        return Inertia::render('Home', [
            'author' => 'Sara Sambree',
            'projects' => $projects,
        ]);
    }
}
