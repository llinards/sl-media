<?php

namespace App\Console\Commands;

use App\Models\Project;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;

#[Signature('projects:import {--update : Replace the texts of projects that are already there}')]
#[Description('Add the first projects with their images, leaving existing projects untouched')]
class ImportProjects extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        /** @var list<array{slug: string, name: string, url: string, color: string, summary: array{lv: string, en: string}, industry: array{lv: string, en: string}, deliverables: array{lv: string, en: string}, solution: array{lv: string, en: string}, technologies: list<string>}> $projects */
        $projects = require database_path('data/projects.php');

        foreach ($projects as $index => $project) {
            $existing = Project::firstWhere('slug', $project['slug']);

            if ($existing !== null) {
                if ($this->option('update')) {
                    $existing->update($project);
                }

                $this->components->twoColumnDetail($project['name'], $this->option('update') ? 'updated' : 'already there, skipped');

                continue;
            }

            Project::create([
                ...$project,
                ...$this->storeImages($project['slug']),
                'position' => $index + 1,
                'is_published' => true,
            ]);

            $this->components->twoColumnDetail($project['name'], 'added');
        }

        return self::SUCCESS;
    }

    /**
     * Copy a project's images to the public disk.
     *
     * @return array<string, string>
     */
    private function storeImages(string $slug): array
    {
        $images = [];

        foreach (['desktop', 'mobile', 'before'] as $variant) {
            $source = database_path("data/project-images/{$slug}/{$variant}.webp");

            if (is_file($source)) {
                $images["{$variant}_image"] = Storage::disk('public')->putFileAs("projects/{$slug}", new File($source), "{$variant}.webp");
            }
        }

        return $images;
    }
}
