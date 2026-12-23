<?php

use App\Models\Project;

it('shows the project in both languages', function () {
    Project::factory()->create(['slug' => 'piemers', 'summary' => ['lv' => 'Kopsavilkums', 'en' => 'Summary']]);

    $this->get('/darbi/piemers')->assertOk()->assertSee('Kopsavilkums')->assertSee(url('/en/work/piemers'));
    $this->get('/en/work/piemers')->assertOk()->assertSee('Summary')->assertSee(url('/darbi/piemers'));
});

it('returns 404 for an unpublished project', function () {
    Project::factory()->unpublished()->create(['slug' => 'melnraksts']);

    $this->get('/darbi/melnraksts')->assertNotFound();
});

it('says a project does not exist in the language of the address', function (string $url, string $text) {
    $this->get($url)->assertNotFound()->assertSee($text);
})->with([
    'Latvian' => ['/darbi/nav-tada', 'Šādas lapas nav'],
    'English' => ['/en/work/no-such-project', 'This page does not exist'],
]);

it('shows every section that has content', function () {
    $project = Project::factory()->create([
        'slug' => 'pilns',
        'challenge' => ['lv' => 'Vecā lapa nestrādāja telefonā.', 'en' => 'x'],
        'outcome' => ['lv' => 'Klienti piesakās paši.', 'en' => 'x'],
        'technologies' => ['Laravel', 'Livewire'],
    ]);

    $this->get('/darbi/pilns')->assertOk()
        ->assertSeeInOrder(['Tehnoloģijas', 'Laravel, Livewire', 'Kas bija jārisina', 'Vecā lapa nestrādāja telefonā.', 'Ko izveidojām', 'Pirms un pēc', 'Kas mainījās', 'Klienti piesakās paši.', 'Tikpat ērta telefonā'])
        ->assertSee('data-before-after', false)
        ->assertSee($project->imageUrl('before'))
        ->assertSee($project->imageUrl('mobile'));
});

it('leaves out sections that have no content', function () {
    Project::factory()->withoutOptionalContent()->create(['slug' => 'iss']);

    $this->get('/darbi/iss')->assertOk()
        ->assertDontSee('Kas bija jārisina')
        ->assertDontSee('Kas mainījās')
        ->assertDontSee('Tehnoloģijas')
        ->assertDontSee('data-before-after', false)
        ->assertDontSee('Tikpat ērta telefonā');
});

it('links to the next project only when there is another one', function () {
    $project = Project::factory()->create(['position' => 1]);
    $this->get("/darbi/{$project->slug}")->assertOk()->assertDontSee('Nākamais projekts');

    $next = Project::factory()->create(['position' => 2]);
    $this->get("/darbi/{$project->slug}")
        ->assertSee('Nākamais projekts')
        ->assertSee(url("/darbi/{$next->slug}"));
});
