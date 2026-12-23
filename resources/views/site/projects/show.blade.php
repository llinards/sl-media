@use('App\Support\LocalizedUrl')
@use('App\Support\StructuredData')

<x-layouts.main
    :title="collect([$project->text('deliverables'), $project->name])->filter()->implode(': ')"
    :description="$project->text('summary')"
    :color="$project->color"
    :structured-data="StructuredData::breadcrumbs([
        __('site.nav.work') => LocalizedUrl::to('projects.index'),
        $project->name => LocalizedUrl::to('projects.show', $project),
    ])"
>
    <div style="--project: {{ $project->color }}">
        <div class="bg-(--project) pb-30 text-white wide:pb-62.5">
            <div class="site-container grid items-end gap-6.5 py-13.5 wide:grid-cols-[1.5fr_1fr] wide:gap-14">
                <h1 class="w-fit text-display text-balance" style="view-transition-name: name-{{ $project->slug }}">{{ $project->name }}</h1>
                <div>
                    <p class="mb-5.5 text-xl/[1.45]">{{ $project->text('summary') }}</p>
                    <x-site.button :href="$project->url" inverted target="_blank" rel="noopener">
                        {{ __('site.projects.visit', ['host' => $project->host()]) }}
                    </x-site.button>
                </div>
            </div>
        </div>

        <div class="site-container -mt-30 wide:-mt-62.5">
            <div
                class="project-frame rounded-xl bg-mist shadow-[0_26px_70px_rgba(0,0,0,0.28)]"
                style="view-transition-name: shot-{{ $project->slug }}"
            >
                {{-- Only a draft can be without its image. --}}
                @if ($project->desktop_image)
                    <img
                        src="{{ $project->imageUrl('desktop') }}"
                        alt="{{ __('site.projects.image_alt', ['name' => $project->name]) }}"
                        fetchpriority="high"
                        class="w-full"
                    />
                @endif
            </div>
            <dl class="grid grid-cols-2 gap-8 pt-11 wide:grid-cols-4">
                @foreach (['industry', 'deliverables'] as $fact)
                    <div>
                        <dt class="text-base text-soft">{{ __("site.projects.{$fact}") }}</dt>
                        <dd class="mt-0.5 text-[1.1875rem]/[1.35] font-bold">
                            @if ($fact === 'deliverables' && $project->service)
                                <a href="{{ LocalizedUrl::to("services.{$project->service}") }}" class="underline underline-offset-4">{{ $project->text($fact) }}</a>
                            @else
                                {{ $project->text($fact) }}
                            @endif
                        </dd>
                    </div>
                @endforeach
                @if ($project->technologies)
                    <div class="col-span-2">
                        <dt class="text-base text-soft">{{ __('site.projects.technologies') }}</dt>
                        <dd class="mt-0.5 text-[1.1875rem]/[1.35] font-bold">{{ implode(', ', $project->technologies) }}</dd>
                    </div>
                @endif
            </dl>
        </div>

        <x-site.project-story :heading="__('site.projects.challenge')" :text="$project->text('challenge')" />
        <x-site.project-story :heading="__('site.projects.solution')" :text="$project->text('solution')" />

        @if ($project->desktop_image && $project->before_image)
            <section class="site-container pt-16 wide:pt-27.5">
                <h2 class="mb-8.5 text-heading">{{ __('site.projects.comparison') }}</h2>
                <x-site.before-after :$project />
            </section>
        @endif

        <x-site.project-story :heading="__('site.projects.outcome')" :text="$project->text('outcome')" />

        @if ($project->mobile_image)
            <section class="mt-16 bg-(--project) py-15 text-white wide:mt-27.5 wide:py-21">
                <div class="site-container grid items-center gap-10 wide:grid-cols-[1fr_1.2fr] wide:gap-17.5">
                    <div>
                        <h2 class="text-heading text-balance">{{ __('site.projects.phone') }}</h2>
                        <p class="mt-4 max-w-[24em] text-xl/normal">{{ __('site.projects.phone_text') }}</p>
                    </div>
                    <img
                        src="{{ $project->imageUrl('mobile') }}"
                        alt="{{ __('site.projects.phone_alt', ['name' => $project->name]) }}"
                        width="780"
                        height="1688"
                        loading="lazy"
                        class="h-auto w-72.5 justify-self-center rounded-[30px] border-7 border-[#0c0c0c] shadow-[0_22px_54px_rgba(0,0,0,0.35)]"
                    />
                </div>
            </section>
        @endif

        @if ($nextProject)
            <section class="site-container flex flex-wrap items-center justify-between gap-7.5 py-20">
                <h2 class="text-heading">{{ $nextProject->name }}</h2>
                <a href="{{ LocalizedUrl::to('projects.show', $nextProject) }}" class="border-b-2 border-current pb-0.5 font-bold">
                    {{ __('site.projects.next') }}<span class="sr-only">: {{ $nextProject->name }}</span>
                </a>
            </section>
        @endif
    </div>
</x-layouts.main>
