@use('App\Support\LocalizedUrl')
@use('App\Support\StructuredData')

<x-layouts.main
    :title="$content['title']"
    :description="$content['description']"
    :structured-data="StructuredData::service($content['name'], $content['description'], LocalizedUrl::to('services.'.$service))"
>
    <div class="site-container grid items-end gap-6.5 pt-8.5 pb-12 wide:grid-cols-[1.5fr_1fr] wide:gap-14 wide:pb-20">
        <h1 class="text-display text-balance">{{ $content['name'] }}</h1>
        <div>
            <p class="mb-6 max-w-[26em] text-xl/normal text-soft">{{ $content['lead'] }}</p>
            <x-site.button href="#contact">{{ $content['cta'] }}</x-site.button>
        </div>
    </div>

    @if ($projects->isNotEmpty())
        <section>
            <h2 class="site-container pb-8 text-heading text-balance wide:pb-12">{{ $content['projects'] }}</h2>
            <x-site.project-blocks :$projects heading="h3" />
        </section>
    @endif

    <x-site.project-story :heading="$content['reason']['heading']" :text="$content['reason']['text']" />

    <x-site.feature-grid :heading="$content['features']['heading']" :items="$content['features']['items']" />

    <section class="site-container grid gap-9 pt-16 wide:grid-cols-[1fr_1.5fr] wide:gap-x-17.5 wide:pt-25">
        <h2 class="text-heading text-balance">{{ $content['steps']['heading'] }}</h2>
        <ol class="grid gap-8">
            @foreach ($content['steps']['items'] as $step)
                <li class="grid grid-cols-[3.25rem_1fr]">
                    <span aria-hidden="true" class="text-subheading">{{ $loop->iteration }}</span>
                    <div>
                        <h3 class="pt-1 text-2xl/tight font-extrabold tracking-tight">{{ $step['title'] }}</h3>
                        <p class="mt-2 max-w-[30em] text-xl/normal text-soft">{{ $step['text'] }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </section>

    <x-site.topic-list :heading="$content['questions']['heading']" :items="$content['questions']['items']" class="pb-16 wide:pb-25" />
</x-layouts.main>
