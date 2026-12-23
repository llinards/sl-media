<?php

use Illuminate\Support\Arr;

beforeEach(function () {
    config(['site.prices' => ['website' => 1100, 'shopify' => 2200, 'booking' => 13300]]);
});

it('shows the starting prices in the style of each language', function (string $address, string $lang, array $prices) {
    $this->get($address)
        ->assertOk()
        ->assertSee('<html lang="'.$lang.'"', false)
        ->assertSeeInOrder($prices)
        ->assertDontSee([':website', ':shopify', ':booking', ':price'])
        ->assertSee('<link rel="canonical" href="'.url($address).'"', false)
        ->assertSee('hreflang="lv" href="'.url('/cik-maksa-majaslapas-izveide').'"', false)
        ->assertSee('hreflang="en" href="'.url('/en/website-prices').'"', false);
})->with([
    'Latvian' => ['/cik-maksa-majaslapas-izveide', 'lv', ["no 1100\u{00A0}€", "no 2200\u{00A0}€", "no 13\u{00A0}300\u{00A0}€"]],
    'English' => ['/en/website-prices', 'en', ['from €1,100', 'from €2,200', 'from €13,300']],
]);

it('answers the price question on the service pages and links to all prices', function (string $address, string $price) {
    $this->get($address)
        ->assertSee($price)
        ->assertSeeInOrder([$price, 'href="'.url('/cik-maksa-majaslapas-izveide').'"', '</section>'], false);
})->with([
    'Shopify stores' => ['/shopify-veikalu-izstrade', "no 2200\u{00A0}€"],
    'booking systems' => ['/rezervaciju-sistemu-izstrade', "no 13\u{00A0}300\u{00A0}€"],
]);

it('is linked from the footer but not listed as a service', function () {
    $footer = str($this->get('/darbi')->getContent())->after('<footer');
    $link = 'href="'.url('/cik-maksa-majaslapas-izveide').'"';

    expect($footer->contains($link))->toBeTrue()
        ->and($footer->between('<nav', '</nav>')->contains($link))->toBeFalse();
});

it('tells search engines where the price page belongs', function () {
    $trail = collect(structuredData($this->get('/cik-maksa-majaslapas-izveide')))->firstWhere('@type', 'BreadcrumbList');

    expect(array_column($trail['itemListElement'], 'name'))->toBe(['S&L Media', 'Cenas']);
});

it('has the same price text keys in both languages', function () {
    $keys = fn (string $locale): array => array_keys(Arr::dot(require lang_path("{$locale}/prices.php")));

    expect($keys('en'))->toEqualCanonicalizing($keys('lv'));
});
