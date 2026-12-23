<?php

use App\Livewire\Projects\Index;
use App\Models\Project;
use App\Models\User;
use Livewire\Livewire;

it('is only for logged-in users', function (string $address) {
    Project::factory()->create(['id' => 7]);

    $this->get($address)->assertRedirect('/login');
})->with(['/dashboard', '/dashboard/projects/create', '/dashboard/projects/7/edit']);

it('lists published projects and drafts in the order of the site', function () {
    Project::factory()->create(['name' => 'Second', 'position' => 2]);
    Project::factory()->create(['name' => 'First', 'position' => 1]);
    Project::factory()->unpublished()->create(['name' => 'Third', 'position' => 3, 'desktop_image' => null]);

    $this->actingAs(User::factory()->create())
        ->get('/dashboard')
        ->assertOk()
        ->assertSeeInOrder(['First', 'Published', 'Second', 'Published', 'Third', 'Draft']);
});

it('changes the order on the site without marking the projects as edited', function () {
    [$first, $second, $third] = Project::factory()->count(3)->sequence(
        ['name' => 'First', 'position' => 1],
        ['name' => 'Second', 'position' => 2],
        ['name' => 'Third', 'position' => 3],
    )->create(['updated_at' => '2026-01-01 12:00:00']);

    Livewire::actingAs(User::factory()->create())
        ->test(Index::class)
        ->call('reorder', $third->id, 0)
        ->assertOk();

    expect(Project::published()->pluck('name')->all())->toBe(['Third', 'First', 'Second'])
        ->and($third->refresh()->updated_at->toDateString())->toBe('2026-01-01');
});
