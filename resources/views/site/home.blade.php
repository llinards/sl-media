@use('App\Support\LocalizedUrl')
@use('App\Support\StructuredData')

<x-layouts.main :title="__('site.home.title')" :description="__('site.home.description')" :structured-data="StructuredData::company()">
    <div class="site-container grid items-end gap-6.5 pt-8.5 pb-9 wide:grid-cols-[1.5fr_1fr] wide:gap-14">
        <h1 class="text-display text-balance">{{ __('site.home.heading') }}</h1>
        <div>
            <p class="mb-6 max-w-[26em] text-xl/normal text-soft">{{ __('site.home.description') }}</p>
            <x-site.button href="#contact">{{ __('site.home.cta') }}</x-site.button>
        </div>
    </div>

    @if ($openingProject)
        <div class="site-container">
            @if ($openingProject->before_image)
                <x-site.before-after :project="$openingProject" intro style="view-transition-name: shot-{{ $openingProject->slug }}" />
            @else
                <div
                    class="project-frame rounded-[14px] bg-mist ring-1 ring-line"
                    style="view-transition-name: shot-{{ $openingProject->slug }}"
                >
                    <img
                        src="{{ $openingProject->imageUrl('desktop') }}"
                        alt="{{ __('site.projects.image_alt', ['name' => $openingProject->name]) }}"
                        fetchpriority="high"
                        class="w-full"
                    />
                </div>
            @endif
            <div class="flex flex-wrap justify-between gap-x-7.5 gap-y-2 pt-4 text-base text-soft">
                <span><b class="mr-1.5 font-bold text-ink">{{ $openingProject->name }}</b> {{ $openingProject->text('industry') }}</span>
                <a href="{{ LocalizedUrl::to('projects.show', $openingProject) }}" class="border-b-2 border-current pb-0.5 font-bold text-ink">
                    {{ __('site.projects.view') }}<span class="sr-only">: {{ $openingProject->name }}</span>
                </a>
            </div>
        </div>
    @endif

    @if ($projects->isNotEmpty())
        <section id="work">
            <div class="site-container pt-18 pb-8 wide:pt-27.5 wide:pb-12">
                <h2 class="text-heading text-balance">{{ __('site.home.work') }}</h2>
            </div>
            <x-site.project-blocks :$projects heading="h3" />
            @if ($hasMoreProjects)
                <div class="site-container pt-12">
                    <x-site.button :href="LocalizedUrl::to('projects.index')">{{ __('site.home.all_projects') }}</x-site.button>
                </div>
            @endif
        </section>
    @endif

    <x-site.services />
</x-layouts.main>
