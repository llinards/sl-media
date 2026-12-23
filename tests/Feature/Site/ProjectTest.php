<?php

use App\Models\Project;

it('lists published projects in order', function () {
    Project::factory()->create(['name' => 'Second', 'position' => 2]);
    Project::factory()->create(['name' => 'First', 'position' => 1]);
    Project::factory()->unpublished()->create(['position' => 0]);

    expect(Project::published()->pluck('name')->all())->toBe(['First', 'Second']);
});

it('returns text in the page language and null when it is blank', function () {
    $project = Project::factory()->create([
        'summary' => ['lv' => 'Latviski', 'en' => 'English'],
        'outcome' => ['lv' => '', 'en' => null],
    ]);

    app()->setLocale('lv');

    expect($project->text('summary'))->toBe('Latviski')
        ->and($project->text('summary', 'en'))->toBe('English')
        ->and($project->text('outcome'))->toBeNull();
});

it('finds the next published project and wraps round', function () {
    $first = Project::factory()->create(['position' => 1]);
    $second = Project::factory()->create(['position' => 2]);
    Project::factory()->unpublished()->create(['position' => 3]);
    $sharingPosition = Project::factory()->create(['position' => 2]);

    expect($first->next()->is($second))->toBeTrue()
        ->and($second->next()->is($sharingPosition))->toBeTrue()
        ->and($sharingPosition->next()->is($first))->toBeTrue();
});

it('has no next project when it is the only published one', function () {
    $project = Project::factory()->create();
    Project::factory()->unpublished()->create();

    expect($project->next())->toBeNull();
});

it('shows the site address without www', function () {
    expect(Project::factory()->make(['url' => 'https://www.piemers.lv/lv'])->host())->toBe('piemers.lv');
});

it('gives image addresses only for images it has', function () {
    $project = Project::factory()->withoutOptionalContent()->make(['desktop_image' => 'projects/piemers/desktop.webp']);

    expect($project->imageUrl('desktop'))->toEndWith('/storage/projects/piemers/desktop.webp')
        ->and($project->imageUrl('mobile'))->toBeNull()
        ->and($project->imageUrl('before'))->toBeNull();
});
