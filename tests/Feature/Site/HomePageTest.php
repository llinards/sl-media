<?php

use App\Models\Project;

it('opens with the first project and lists the next five', function () {
    Project::factory()->count(7)->sequence(fn ($sequence) => [
        'position' => $sequence->index,
        'name' => "Projekts {$sequence->index}",
    ])->create();

    $this->get('/')->assertOk()
        ->assertSee('data-before-after', false)
        ->assertSeeInOrder(['Projekts 0', 'Projekts 1', 'Projekts 5'])
        ->assertDontSee('Projekts 6')
        ->assertSee('Visi darbi');
});

it('does not link to all projects when they are already on the page', function () {
    Project::factory()->count(6)->create();

    $this->get('/')->assertOk()->assertDontSee('Visi darbi');
});

it('opens with a plain screenshot when the first project has no old version', function () {
    $project = Project::factory()->create(['before_image' => null]);

    $this->get('/')->assertOk()
        ->assertDontSee('data-before-after', false)
        ->assertSee($project->imageUrl('desktop'));
});

it('shows no project section when the opening project is the only one', function () {
    Project::factory()->create();

    $this->get('/')->assertOk()->assertDontSee('Uzņēmumi, kuru lapas jau ir jaunas');
});

it('works before any project is loaded', function () {
    $this->get('/')->assertOk()
        ->assertSee('Jūsu uzņēmums ir izaudzis')
        ->assertDontSee('Uzņēmumi, kuru lapas jau ir jaunas');
});
