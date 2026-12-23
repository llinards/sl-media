<?php

use App\Models\Project;
use Illuminate\Support\Arr;

it('shows the booking system page in both languages', function (string $address, string $lang, string $heading) {
    $this->get($address)
        ->assertOk()
        ->assertSee('<html lang="'.$lang.'"', false)
        ->assertSeeInOrder(['<h1', $heading, '</h1>'], false)
        ->assertSee('<link rel="canonical" href="'.url($address).'"', false)
        ->assertSee('hreflang="lv" href="'.url('/rezervaciju-sistemu-izstrade').'"', false)
        ->assertSee('hreflang="en" href="'.url('/en/booking-system-development').'"', false);
})->with([
    'Latvian' => ['/rezervaciju-sistemu-izstrade', 'lv', 'Rezervāciju sistēmu izstrāde'],
    'English' => ['/en/booking-system-development', 'en', 'Booking system development'],
]);

it('shows only the published projects that belong to the service', function () {
    Project::factory()->create(['slug' => 'vingrosanas-studija', 'name' => 'Studija']);
    Project::factory()->unpublished()->create(['slug' => 'siguldas-skati', 'name' => 'Melnraksts']);
    Project::factory()->create(['slug' => 'cits', 'name' => 'Cits projekts']);

    $this->get('/rezervaciju-sistemu-izstrade')
        ->assertSee('data-project="vingrosanas-studija"', false)
        ->assertDontSee('Melnraksts')
        ->assertDontSee('Cits projekts');
});

it('hides the projects section when there is nothing to show', function () {
    $this->get('/rezervaciju-sistemu-izstrade')->assertOk()->assertDontSee(__('services.booking.projects', locale: 'lv'));
});

it('links to the service from the footer and from its projects', function () {
    $link = 'href="'.url('/rezervaciju-sistemu-izstrade').'"';
    Project::factory()->create(['slug' => 'vingrosanas-studija']);
    Project::factory()->create(['slug' => 'cits']);

    expect(substr_count($this->get('/darbi/vingrosanas-studija')->getContent(), $link))->toBe(2)
        ->and(substr_count($this->get('/darbi/cits')->getContent(), $link))->toBe(1);
});

it('describes the service to search engines', function () {
    $data = collect(structuredData($this->get('/rezervaciju-sistemu-izstrade')));

    expect($data->firstWhere('@type', 'Service'))
        ->name->toBe('Rezervāciju sistēmu izstrāde')
        ->url->toBe(url('/rezervaciju-sistemu-izstrade'))
        ->and($data->firstWhere('@type', 'BreadcrumbList')['itemListElement'])->toHaveCount(2);
});

it('has the same service text keys in both languages', function () {
    $keys = fn (string $locale): array => array_keys(Arr::dot(require lang_path("{$locale}/services.php")));

    expect($keys('en'))->toEqualCanonicalizing($keys('lv'));
});
