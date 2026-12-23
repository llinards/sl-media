<?php

use App\Models\Project;
use Illuminate\Support\Arr;

it('shows every service page in both languages', function (string $lang, string $heading, string $latvian, string $english) {
    $address = $lang === 'lv' ? $latvian : $english;

    $this->get($address)
        ->assertOk()
        ->assertSee('<html lang="'.$lang.'"', false)
        ->assertSeeInOrder(['<h1', $heading, '</h1>'], false)
        ->assertSee('<link rel="canonical" href="'.url($address).'"', false)
        ->assertSee('hreflang="lv" href="'.url($latvian).'"', false)
        ->assertSee('hreflang="en" href="'.url($english).'"', false);
})->with([
    'Shopify stores in Latvian' => ['lv', 'Shopify veikalu izstrāde', '/shopify-veikalu-izstrade', '/en/shopify-store-development'],
    'Shopify stores in English' => ['en', 'Shopify store development', '/shopify-veikalu-izstrade', '/en/shopify-store-development'],
    'booking systems in Latvian' => ['lv', 'Rezervāciju sistēmu izstrāde', '/rezervaciju-sistemu-izstrade', '/en/booking-system-development'],
    'booking systems in English' => ['en', 'Booking system development', '/rezervaciju-sistemu-izstrade', '/en/booking-system-development'],
]);

it('shows only the published projects that belong to the service', function () {
    Project::factory()->create(['slug' => 'vingrosanas-studija', 'name' => 'Studija', 'service' => 'booking']);
    Project::factory()->unpublished()->create(['name' => 'Melnraksts', 'service' => 'booking']);
    Project::factory()->create(['name' => 'Cits projekts', 'service' => 'shopify']);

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
    Project::factory()->create(['slug' => 'vingrosanas-studija', 'service' => 'booking']);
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

it('links to the Shopify page from the online shops on the homepage', function (string $home, string $title, string $page) {
    $this->get($home)->assertSeeInOrder(['<dt', 'href="'.url($page).'"', $title, '</dt>'], false);
})->with([
    'Latvian' => ['/', 'Interneta veikali', '/shopify-veikalu-izstrade'],
    'English' => ['/en', 'Online shops', '/en/shopify-store-development'],
]);
