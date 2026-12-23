<x-layouts.main :title="__('site.projects.title')" :description="__('site.projects.description')">
    <div class="site-container pt-8.5 pb-12">
        <h1 class="text-display text-balance">{{ __('site.projects.heading') }}</h1>
        <p class="mt-5 max-w-[30em] text-xl/normal text-soft">{{ __('site.projects.description') }}</p>
    </div>
    <x-site.project-blocks :$projects />
</x-layouts.main>
