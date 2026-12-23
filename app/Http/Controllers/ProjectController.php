<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Contracts\View\View;

class ProjectController extends Controller
{
    /**
     * Show all published projects.
     */
    public function index(): View
    {
        return view('site.projects.index', [
            'projects' => Project::published()->get(),
        ]);
    }

    /**
     * Show one published project.
     */
    public function show(Project $project): View
    {
        abort_unless($project->is_published, 404);

        return view('site.projects.show', [
            'project' => $project,
            'nextProject' => $project->next(),
            'service' => array_find_key(
                config('site.services'),
                fn (array $service): bool => in_array($project->slug, $service['projects'], true),
            ),
        ]);
    }
}
