@use('App\Support\LocalizedUrl')

<x-layouts.main :title="__('site.not_found.title')" :indexable="false">
    <div class="site-container py-20 wide:py-32">
        <h1 class="text-display text-balance">{{ __('site.not_found.heading') }}</h1>
        <p class="mt-5 mb-8 max-w-[26em] text-xl/normal text-soft">{{ __('site.not_found.text') }}</p>
        <x-site.button :href="LocalizedUrl::to('home')">{{ __('site.not_found.home') }}</x-site.button>
    </div>
</x-layouts.main>
