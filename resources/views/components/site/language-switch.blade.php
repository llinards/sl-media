@use('App\Support\LocalizedUrl')

<span role="group" aria-label="{{ __('site.nav.language') }}" {{ $attributes->class('whitespace-nowrap') }}>
    @foreach (['lv' => 'Latviešu', 'en' => 'English'] as $locale => $language)
        @if (! $loop->first)
            <span aria-hidden="true">/</span>
        @endif
        <a
            href="{{ LocalizedUrl::alternate($locale) }}"
            lang="{{ $locale }}"
            hreflang="{{ $locale }}"
            aria-label="{{ $language }}"
            @if ($locale === app()->getLocale()) aria-current="true" @endif
            class="underline-offset-5 hover:underline aria-[current]:font-bold"
        >{{ strtoupper($locale) }}</a>
    @endforeach
</span>
