<?php

use App\Livewire\ReviewRequestForm;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

it('shows the privacy policy in both languages', function () {
    $this->get('/privatuma-politika')->assertOk()->assertSee('Privātuma politika')->assertSee('Datu valsts inspekcij');
    $this->get('/en/privacy-policy')->assertOk()->assertSee('Privacy policy')->assertSee('Data State Inspectorate');
});

it('links to the privacy policy from the footer and the consent checkbox', function () {
    $this->get('/en')->assertSee('href="'.url('/en/privacy-policy').'"', false);

    app()->setLocale('lv');

    Livewire::test(ReviewRequestForm::class)->assertSee('href="'.url('/privatuma-politika').'"', false);
});

it('keeps the about page hidden until it is published', function () {
    $this->get('/par-mums')->assertNotFound();

    config(['site.about_published' => true]);

    $this->get('/par-mums')->assertOk();
    $this->get('/en/about')->assertOk();
    $this->get('/')->assertSee('Par mums');
});

it('has the preview image that shared links use', function () {
    $this->get('/')->assertSee('<meta property="og:image" content="'.asset('images/og-image.jpg').'"', false);

    expect(public_path('images/og-image.jpg'))->toBeFile()
        ->and(array_slice(getimagesize(public_path('images/og-image.jpg')), 0, 2))->toBe([1200, 630]);
});

it('never mentions the design partner', function (string $url) {
    Storage::fake('public');
    $this->artisan('projects:import');

    expect(strtolower($this->get($url)->assertOk()->getContent()))->not->toContain('simple design')->not->toContain('simpledesign');
})->with([
    '/', '/en', '/darbi', '/en/work', '/darbi/skin-profile', '/en/work/hike-your-mind', '/darbi/modern-house',
    '/darbi/storex', '/darbi/siguldas-skati', '/darbi/vingrosanas-studija', '/privatuma-politika',
]);
