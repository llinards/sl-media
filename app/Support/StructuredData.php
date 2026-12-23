<?php

namespace App\Support;

/**
 * Describes the site to search engines in the schema.org vocabulary.
 */
class StructuredData
{
    /**
     * Describe the company and its website.
     *
     * @return array<string, mixed>
     */
    public static function company(): array
    {
        $home = LocalizedUrl::to('home', locale: 'lv');

        return self::graph([
            [
                '@type' => 'ProfessionalService',
                '@id' => "{$home}#company",
                'name' => 'S&L Media',
                'legalName' => config('site.name'),
                'description' => __('site.home.description'),
                'url' => $home,
                'logo' => asset('logo-black.png'),
                'image' => asset('images/og-image.jpg'),
                'email' => config('site.email'),
                'telephone' => str_replace(' ', '', config('site.phone')),
                'address' => ['@type' => 'PostalAddress', ...config('site.postal_address')],
                'areaServed' => ['@type' => 'Country', 'name' => 'Latvia'],
            ],
            [
                '@type' => 'WebSite',
                '@id' => "{$home}#website",
                'name' => 'S&L Media',
                'url' => $home,
                'inLanguage' => ['lv', 'en'],
                'publisher' => ['@id' => "{$home}#company"],
            ],
        ]);
    }

    /**
     * Describe one service and where its page belongs.
     *
     * @return array<string, mixed>
     */
    public static function service(string $name, string $description, string $url): array
    {
        $home = LocalizedUrl::to('home', locale: 'lv');

        return self::graph([
            [
                '@type' => 'Service',
                'name' => $name,
                'description' => $description,
                'url' => $url,
                'provider' => ['@type' => 'ProfessionalService', '@id' => "{$home}#company", 'name' => 'S&L Media', 'url' => $home],
                'areaServed' => ['@type' => 'Country', 'name' => 'Latvia'],
            ],
            self::trail([$name => $url]),
        ]);
    }

    /**
     * Describe where a page belongs, starting from the homepage.
     *
     * @param  array<string, string>  $pages  Page names and their addresses.
     * @return array<string, mixed>
     */
    public static function breadcrumbs(array $pages): array
    {
        return self::graph([self::trail($pages)]);
    }

    /**
     * @param  array<string, string>  $pages
     * @return array<string, mixed>
     */
    private static function trail(array $pages): array
    {
        $items = [];

        foreach (['S&L Media' => LocalizedUrl::to('home')] + $pages as $name => $url) {
            $items[] = ['@type' => 'ListItem', 'position' => count($items) + 1, 'name' => (string) $name, 'item' => $url];
        }

        return ['@type' => 'BreadcrumbList', 'itemListElement' => $items];
    }

    /**
     * @param  list<array<string, mixed>>  $nodes
     * @return array<string, mixed>
     */
    private static function graph(array $nodes): array
    {
        return ['@context' => 'https://schema.org', '@graph' => $nodes];
    }
}
