<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    private const int PROJECT_LIMIT = 6;

    /**
     * Show the homepage. The first project opens it and the rest are listed below.
     */
    public function __invoke(): View
    {
        $projects = Project::published()->limit(self::PROJECT_LIMIT + 1)->get();

        return view('site.home', [
            'openingProject' => $projects->first(),
            'projects' => $projects->slice(1, self::PROJECT_LIMIT - 1),
            'hasMoreProjects' => $projects->count() > self::PROJECT_LIMIT,
        ]);
    }
}
