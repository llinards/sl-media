@use('App\Support\LocalizedUrl')

@props([
    'title',
    'description' => null,
    'indexable' => true,
    'color' => null,
    'structuredData' => null,
])

@php
    $locale = app()->getLocale();
    $fullTitle = "{$title} | S&L Media";
    $canonicalUrl = LocalizedUrl::alternate($locale);
@endphp

<!DOCTYPE html>
<html lang="{{ $locale }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <script>document.documentElement.dataset.js = ''</script>
        <title>{{ $fullTitle }}</title>
        @if ($description)
            <meta name="description" content="{{ $description }}" />
        @endif

        @if ($indexable)
            <link rel="canonical" href="{{ $canonicalUrl }}" />
            <link rel="alternate" hreflang="lv" href="{{ LocalizedUrl::alternate('lv') }}" />
            <link rel="alternate" hreflang="en" href="{{ LocalizedUrl::alternate('en') }}" />
            <link rel="alternate" hreflang="x-default" href="{{ LocalizedUrl::alternate('lv') }}" />

            <meta property="og:type" content="website" />
            <meta property="og:site_name" content="S&L Media" />
            <meta property="og:locale" content="{{ $locale === 'lv' ? 'lv_LV' : 'en_GB' }}" />
            <meta property="og:url" content="{{ $canonicalUrl }}" />
            <meta property="og:title" content="{{ $fullTitle }}" />
            @if ($description)
                <meta property="og:description" content="{{ $description }}" />
            @endif
            <meta property="og:image" content="{{ asset('images/og-image.jpg') }}" />
            <meta name="twitter:card" content="summary_large_image" />

            @if ($structuredData)
                <script type="application/ld+json">@json($structuredData)</script>
            @endif
        @else
            <meta name="robots" content="noindex" />
        @endif

        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any" />
        <link rel="icon" href="{{ asset('favicon-32x32.png') }}" type="image/png" />
        <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}" />

        @fonts('site')
        @livewireStyles
        @vite(['resources/css/app.css', 'resources/css/motion.css', 'resources/js/app.js'])
    </head>
    <body class="site font-site flex min-h-screen flex-col bg-white text-lg/normal text-ink antialiased">
        <a href="#content" class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:bg-ink focus:p-4 focus:text-white">
            {{ __('site.nav.skip') }}
        </a>
        <div @class(['bg-(--project) text-white' => $color]) @style(["--project: {$color}" => $color])>
            <x-site.header :inverted="filled($color)" />
        </div>
        <main id="content" class="flex-1">
            {{ $slot }}
        </main>
        <x-site.contact />
        <x-site.footer />

        {{-- Livewire adds its script by itself only to pages that exist, and the form is on the 404 page too. --}}
        @livewireScripts
    </body>
</html>
