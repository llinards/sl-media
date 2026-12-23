<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Support\LocalizedUrl;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;

class SitemapController extends Controller
{
    private const array LOCALES = ['lv', 'en'];

    /**
     * List every public page in every language for search engines.
     */
    public function __invoke(): Response
    {
        $services = array_map(fn (string $service): string => "services.{$service}", array_keys(config('site.services')));

        $pages = collect(['home', 'projects.index', ...$services, 'prices', 'about', 'privacy'])
            ->reject(fn (string $name): bool => $name === 'about' && ! config('site.about_published'))
            ->map(fn (string $name): array => $this->page($name));

        $projects = Project::published()->get()
            ->map(fn (Project $project): array => $this->page('projects.show', $project, $project->updated_at));

        return response()
            ->view('sitemap', ['pages' => $pages->concat($projects)])
            ->header('Content-Type', 'application/xml');
    }

    /**
     * @return array{urls: array<string, string>, updatedAt: ?Carbon}
     */
    private function page(string $name, mixed $parameters = [], ?Carbon $updatedAt = null): array
    {
        $urls = [];

        foreach (self::LOCALES as $locale) {
            $urls[$locale] = LocalizedUrl::to($name, $parameters, $locale);
        }

        return ['urls' => $urls, 'updatedAt' => $updatedAt];
    }
}
