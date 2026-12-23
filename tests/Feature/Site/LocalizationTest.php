<?php

use Illuminate\Support\Arr;

it('serves each language with its own language links', function (string $url, string $lang) {
    $this->get($url)
        ->assertOk()
        ->assertSee('<html lang="'.$lang.'"', false)
        ->assertSee('<link rel="canonical" href="'.url($url).'"', false)
        ->assertSee('<link rel="alternate" hreflang="lv" href="'.url('/').'"', false)
        ->assertSee('<link rel="alternate" hreflang="en" href="'.url('/en').'"', false)
        ->assertSee('<link rel="alternate" hreflang="x-default" href="'.url('/').'"', false);
})->with([
    'Latvian' => ['/', 'lv'],
    'English' => ['/en', 'en'],
]);

it('shows the not found page in the language of the address', function (string $url, string $text) {
    $this->get($url)
        ->assertNotFound()
        ->assertSee($text)
        ->assertSee('noindex')
        ->assertDontSee('rel="canonical"', false);
})->with([
    'Latvian' => ['/nav-tadas-lapas', 'Šādas lapas nav'],
    'English' => ['/en/no-such-page', 'This page does not exist'],
]);

it('has the same text keys in both languages', function () {
    $keys = fn (string $locale): array => array_keys(Arr::dot(require lang_path("{$locale}/site.php")));

    expect($keys('en'))->toEqualCanonicalizing($keys('lv'));
});

it('hides the about link until the page is published', function () {
    $this->get('/')->assertOk()->assertDontSee('Par mums');
});

it('keeps the login page in English', function () {
    $this->get('/login')->assertOk()->assertSee('<html lang="en"', false);
});
