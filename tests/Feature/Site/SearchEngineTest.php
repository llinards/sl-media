<?php

use App\Models\Project;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Testing\TestResponse;

/**
 * @return list<array<string, mixed>>
 */
function structuredData(TestResponse $response): array
{
    preg_match('~<script type="application/ld\+json">(.*?)</script>~s', $response->assertOk()->getContent(), $matches);

    return json_decode($matches[1] ?? '{}', true, flags: JSON_THROW_ON_ERROR)['@graph'] ?? [];
}

/**
 * Request an address exactly as written, because the usual helpers remove a slash at the end.
 *
 * @param  array<string, string>  $server
 */
function requestExactly(string $address, array $server = []): TestResponse
{
    return TestResponse::fromBaseResponse(app(Kernel::class)->handle(Request::create(url('/').$address, server: $server)));
}

it('lists every public page in both languages in the sitemap', function () {
    Project::factory()->create(['slug' => 'piemers']);
    Project::factory()->unpublished()->create(['slug' => 'melnraksts']);

    $response = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml');
    $addresses = array_map(strval(...), simplexml_load_string($response->getContent())->xpath('//*[local-name()="loc"]'));

    expect($addresses)->toEqualCanonicalizing(array_map(url(...), [
        '/', '/en', '/darbi', '/en/work', '/darbi/piemers', '/en/work/piemers', '/privatuma-politika', '/en/privacy-policy',
    ]));
    $response->assertSee('hreflang="en" href="'.url('/en/work/piemers').'"', false);
});

it('adds the about page to the sitemap once it is published', function () {
    config(['site.about_published' => true]);

    $this->get('/sitemap.xml')->assertSee(url('/par-mums'))->assertSee(url('/en/about'));
});

it('points search engines to the sitemap', function () {
    expect(file_get_contents(public_path('robots.txt')))->toContain('Sitemap: https://slmedia.lv/sitemap.xml');
});

it('describes the company to search engines', function () {
    $company = collect(structuredData($this->get('/')))->firstWhere('@type', 'ProfessionalService');

    expect($company)
        ->name->toBe('S&L Media')
        ->legalName->toBe('S&L Media SIA')
        ->url->toBe(url('/'))
        ->telephone->toBe('+37128324128')
        ->and($company['address'])->toMatchArray(['addressLocality' => 'Mālpils', 'postalCode' => 'LV-2152', 'addressCountry' => 'LV']);
});

it('tells search engines where a project page belongs', function () {
    Project::factory()->create(['slug' => 'piemers', 'name' => '</script>Piemērs']);

    $trail = collect(structuredData($this->get('/darbi/piemers')))->firstWhere('@type', 'BreadcrumbList');

    expect(array_column($trail['itemListElement'], 'name'))->toBe(['S&L Media', 'Darbi', '</script>Piemērs'])
        ->and(array_column($trail['itemListElement'], 'item'))->toBe([url('/'), url('/darbi'), url('/darbi/piemers')]);
});

it('keeps both forms of the company address the same', function () {
    expect(config('site.address'))->toContain(...array_values(array_diff_key(config('site.postal_address'), ['addressCountry' => ''])));
});

it('says what was built in the title of a project page', function () {
    Project::factory()->create(['slug' => 'piemers', 'name' => 'Piemērs', 'deliverables' => ['lv' => 'Shopify veikals', 'en' => 'Shopify store']]);

    $this->get('/darbi/piemers')->assertSee('<title>Shopify veikals: Piemērs | S&amp;L Media</title>', false);
    $this->get('/en/work/piemers')->assertSee('<title>Shopify store: Piemērs | S&amp;L Media</title>', false);
});

it('sends duplicate addresses to the real one', function (string $duplicate, string $real) {
    requestExactly($duplicate)->assertMovedPermanently()->assertHeader('Location', url('/').$real);
})->with([
    'slash at the end' => ['/darbi/', '/darbi'],
    'English homepage' => ['/en/', '/en'],
    'with a query' => ['/darbi/?utm_source=google&b=1&a=2', '/darbi?utm_source=google&b=1&a=2'],
    'address that looks like another site' => ['//example.com/', '/example.com'],
]);

it('sends addresses with index.php to the real one', function (string $duplicate, string $real) {
    $realAddress = url('/').$real;

    requestExactly($duplicate, ['SCRIPT_NAME' => '/index.php', 'SCRIPT_FILENAME' => public_path('index.php')])
        ->assertMovedPermanently()
        ->assertHeader('Location', $realAddress);
})->with([
    'homepage' => ['/index.php', '/'],
    'inner page' => ['/index.php/darbi', '/darbi'],
]);

it('leaves the real addresses alone', function (string $address) {
    requestExactly($address, ['SCRIPT_NAME' => '/index.php', 'SCRIPT_FILENAME' => public_path('index.php')])->assertOk();
})->with(['/', '/en', '/darbi', '/?utm_source=google']);

it('keeps the login page out of search results', function () {
    $this->get('/login')->assertOk()->assertSee('<meta name="robots" content="noindex" />', false);
});
