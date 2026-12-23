<?php

use App\Models\Project;

it('shows published projects and hides unpublished ones', function () {
    Project::factory()->create(['name' => 'Redzams']);
    Project::factory()->unpublished()->create(['name' => 'Melnraksts']);

    $this->get('/darbi')->assertOk()->assertSee('Redzams')->assertDontSee('Melnraksts');
});

it('links each project to its page in the same language', function () {
    Project::factory()->create(['slug' => 'piemers']);

    $this->get('/darbi')->assertSee('href="'.url('/darbi/piemers').'"', false);
    $this->get('/en/work')->assertSee('href="'.url('/en/work/piemers').'"', false);
});

it('leaves no gap in the grid', function (int $projects, int $wide) {
    Project::factory()->count($projects)->create();

    expect(substr_count($this->get('/en/work')->assertOk()->getContent(), 'data-wide'))->toBe($wide);
})->with([
    'one project' => [1, 1],
    'two projects' => [2, 2],
    'three projects' => [3, 1],
    'four projects' => [4, 2],
    'five projects' => [5, 1],
]);
