<?php

use App\Models\Project;
use Illuminate\Support\Facades\Storage;

it('loads the six projects with their images', function () {
    Storage::fake('public');

    $this->artisan('projects:import')->assertSuccessful();

    expect(Project::published()->pluck('slug')->all())->toBe([
        'skin-profile', 'hike-your-mind', 'vingrosanas-studija', 'siguldas-skati', 'modern-house', 'storex',
    ]);

    Project::all()->each(function (Project $project) {
        Storage::disk('public')->assertExists(array_filter([$project->desktop_image, $project->mobile_image, $project->before_image]));
        Storage::disk('public')->assertExists(str_replace('.webp', '-800.webp', $project->desktop_image));

        foreach (['summary', 'industry', 'deliverables', 'solution'] as $field) {
            expect($project->text($field, 'lv'))->not->toBeNull()
                ->and($project->text($field, 'en'))->not->toBeNull();
        }

        expect($project->technologies)->not->toBeEmpty();
    });

    expect(Project::where('service', 'shopify')->pluck('slug')->all())->toBe(['skin-profile', 'hike-your-mind'])
        ->and(Project::where('service', 'booking')->pluck('slug')->all())->toBe(['vingrosanas-studija', 'siguldas-skati']);
});

it('keeps edits and adds no duplicates when run again', function () {
    Storage::fake('public');
    $this->artisan('projects:import');
    Project::firstWhere('slug', 'storex')->update(['name' => 'Edited']);

    $this->artisan('projects:import')->assertSuccessful();

    expect(Project::count())->toBe(6)
        ->and(Project::firstWhere('slug', 'storex')->name)->toBe('Edited');
});
