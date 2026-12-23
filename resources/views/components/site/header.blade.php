@use('App\Support\LocalizedUrl')

@props(['inverted' => false])

@php
    $links = [
        LocalizedUrl::to('projects.index') => __('site.nav.work'),
        LocalizedUrl::to('home').'#services' => __('site.nav.services'),
        LocalizedUrl::to('prices') => __('site.nav.prices'),
    ];

    if (config('site.about_published')) {
        $links[LocalizedUrl::to('about')] = __('site.nav.about');
    }
@endphp

<header class="site-container relative flex items-center gap-3 py-5 text-[1.0625rem] font-medium wide:gap-8.5">
    <a href="{{ LocalizedUrl::to('home') }}" aria-label="{{ __('site.nav.home') }}" class="mr-auto">
        <span
            class="block aspect-[480/393] w-19 bg-current mask-contain mask-no-repeat"
            style="mask-image: url('{{ asset('logo-mark.png') }}')"
        ></span>
    </a>

    <nav aria-label="{{ __('site.nav.label') }}" class="hidden items-center gap-8.5 wide:flex">
        @foreach ($links as $url => $label)
            <a href="{{ $url }}" class="underline-offset-5 hover:underline">{{ $label }}</a>
        @endforeach
        <x-site.language-switch />
    </nav>

    <a
        href="#contact"
        @class([
            'rounded-lg px-5 py-2.5 text-base font-bold whitespace-nowrap',
            'bg-ink text-white hover:bg-[#3a4044]' => ! $inverted,
            'bg-white text-ink hover:bg-[#e6e6e6]' => $inverted,
        ])
    >
        {{ __('site.nav.contact') }}
    </a>

    <details data-menu class="wide:hidden">
        <summary class="cursor-pointer list-none rounded-lg border-2 px-4 py-2 text-base font-bold [&::-webkit-details-marker]:hidden">
            {{ __('site.nav.menu') }}
        </summary>
        <nav
            aria-label="{{ __('site.nav.label') }}"
            class="absolute inset-x-5 top-full z-20 grid gap-1 rounded-lg bg-white p-3 text-xl text-ink shadow-xl ring-1 ring-line"
        >
            @foreach ($links as $url => $label)
                <a href="{{ $url }}" class="rounded-md px-3 py-3 hover:bg-mist">{{ $label }}</a>
            @endforeach
            <x-site.language-switch class="px-3 py-3" />
        </nav>
    </details>
</header>
