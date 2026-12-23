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

        foreach (['summary', 'industry', 'deliverables', 'solution'] as $field) {
            expect($project->text($field, 'lv'))->not->toBeNull()
                ->and($project->text($field, 'en'))->not->toBeNull();
        }

        expect($project->technologies)->not->toBeEmpty();
    });
});

it('keeps edits and adds no duplicates when run again', function () {
    Storage::fake('public');
    $this->artisan('projects:import');
    Project::firstWhere('slug', 'storex')->update(['name' => 'Edited']);

    $this->artisan('projects:import')->assertSuccessful();

    expect(Project::count())->toBe(6)
        ->and(Project::firstWhere('slug', 'storex')->name)->toBe('Edited');
});

it('replaces the texts of existing projects when asked, but not their order or visibility', function () {
    Storage::fake('public');
    $this->artisan('projects:import');
    $storex = Project::firstWhere('slug', 'storex');
    $solution = $storex->solution;
    $storex->update(['solution' => ['lv' => 'Vecs', 'en' => 'Old'], 'technologies' => null, 'position' => 9, 'is_published' => false]);

    $this->artisan('projects:import', ['--update' => true])->assertSuccessful();

    expect(Project::count())->toBe(6)
        ->and($storex->refresh()->solution)->toBe($solution)
        ->and($storex->technologies)->toBe(['Laravel', 'Tailwind CSS'])
        ->and($storex->position)->toBe(9)
        ->and($storex->is_published)->toBeFalse();
});
