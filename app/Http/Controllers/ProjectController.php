<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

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
     * Show one published project. Logged-in users can also look at drafts.
     */
    public function show(Request $request, Project $project): View
    {
        abort_unless($project->is_published || $request->user() !== null, 404);

        return view('site.projects.show', [
            'project' => $project,
            'nextProject' => $project->next(),
        ]);
    }
}
