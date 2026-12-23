<x-layouts.main :title="__('site.home.title')" :description="__('site.home.description')">
    <div class="site-container grid items-end gap-6.5 pt-8.5 pb-9 wide:grid-cols-[1.5fr_1fr] wide:gap-14">
        <h1 class="text-display text-balance">{{ __('site.home.heading') }}</h1>
        <div>
            <p class="mb-6 max-w-[26em] text-xl/normal text-soft">{{ __('site.home.lead') }}</p>
            <x-site.button href="#contact">{{ __('site.home.cta') }}</x-site.button>
        </div>
    </div>
</x-layouts.main>
