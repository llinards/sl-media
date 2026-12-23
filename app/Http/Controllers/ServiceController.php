<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Contracts\View\View;

class ServiceController extends Controller
{
    /**
     * Show the page of one service together with the projects that prove it.
     */
    public function __invoke(string $service): View
    {
        return view('site.service', [
            'service' => $service,
            'content' => __("services.{$service}"),
            'projects' => Project::published()->whereIn('slug', config("site.services.{$service}.projects"))->get(),
        ]);
    }
}
